<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Cashflow;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CashflowController extends Controller
{
    // GET /cashflow?buku_id=1&bulan=12&tahun=2026
    public function index(Request $request)
    {
        $request->validate(['buku_id' => 'required|integer']);
        $this->bukuMilikSaya($request->buku_id);

        return Cashflow::where('user_id', auth()->id())
            ->where('buku_id', $request->buku_id)
            ->whereMonth('dates_time', $request->query('bulan', now()->month))
            ->whereYear('dates_time', $request->query('tahun', now()->year))
            ->orderByDesc('dates_time')->orderByDesc('id')
            ->get()
            ->map(fn ($c) => [
                'id'          => $c->id,
                'status'      => $c->status,
                'kategori'    => $c->kategori,
                'total'       => $c->total,
                'tanggal'     => $c->dates_time->format('Y-m-d'),
                'catatan'     => $c->catatan,
                'is_transfer' => $c->transfer_id !== null,
            ]);
    }

    // POST /cashflow
    //  - income / outcome : {status, buku_id, kategori, total, tanggal?, catatan?}
    //  - transfer (Pindah): {status:'transfer', buku_id, buku_tujuan_id, total, tanggal?, catatan?}
    public function store(Request $request)
    {
        $uid = auth()->id();
        $milikku = Rule::exists('buku', 'id')->where('user_id', $uid);

        $v = $request->validate([
            'status'         => 'required|in:income,outcome,transfer',
            'buku_id'        => ['required', 'integer', $milikku],
            'buku_tujuan_id' => ['required_if:status,transfer', 'nullable', 'integer', 'different:buku_id', $milikku],
            'kategori'       => 'required_unless:status,transfer|nullable|string|max:30',
            'total'          => 'required|numeric|min:0.01|max:9999999999',
            'tanggal'        => 'nullable|date',
            'catatan'        => 'nullable|string|max:100',
        ]);

        $waktu = $this->gabungWaktu($v['tanggal'] ?? null);

        if ($v['status'] === 'transfer') {
            $tid  = (string) Str::uuid();
            $asal   = Buku::find($v['buku_id']);
            $tujuan = Buku::find($v['buku_tujuan_id']);
            $dasar = ['user_id' => $uid, 'total' => $v['total'], 'dates_time' => $waktu, 'transfer_id' => $tid];

            Cashflow::create($dasar + ['buku_id' => $asal->id, 'status' => 'outcome',
                'kategori' => 'Pindah', 'catatan' => $v['catatan'] ?? 'ke ' . $tujuan->nama]);
            Cashflow::create($dasar + ['buku_id' => $tujuan->id, 'status' => 'income',
                'kategori' => 'Pindah', 'catatan' => $v['catatan'] ?? 'dari ' . $asal->nama]);

            return response()->json(['success' => true], 201);
        }

        $c = Cashflow::create([
            'user_id'    => $uid,
            'buku_id'    => $v['buku_id'],
            'status'     => $v['status'],
            'kategori'   => $v['kategori'],
            'total'      => $v['total'],
            'dates_time' => $waktu,
            'catatan'    => $v['catatan'] ?? null,
        ]);
        return response()->json(['success' => true, 'id' => $c->id], 201);
    }

    // PUT /cashflow/{id}  (edit angka, kategori, tanggal, catatan)
    public function update(Request $request, $id)
    {
        $c = Cashflow::where('user_id', auth()->id())->findOrFail($id);

        if ($c->transfer_id) {
            return response()->json(['message' => 'Catatan Pindah tidak bisa diedit. Hapus lalu buat ulang.'], 422);
        }

        $v = $request->validate([
            'kategori' => 'sometimes|string|max:30',
            'total'    => 'sometimes|numeric|min:0.01|max:9999999999',
            'tanggal'  => 'sometimes|date',
            'catatan'  => 'nullable|string|max:100',
        ]);

        if (isset($v['tanggal'])) {
            $v['dates_time'] = Carbon::parse($v['tanggal'])->setTimeFrom($c->dates_time);
            unset($v['tanggal']);
        }
        $c->update($v);
        return response()->json(['success' => true]);
    }

    // DELETE /cashflow/{id}  (Pindah: pasangannya ikut terhapus)
    public function destroy($id)
    {
        $c = Cashflow::where('user_id', auth()->id())->findOrFail($id);

        if ($c->transfer_id) {
            Cashflow::where('user_id', auth()->id())->where('transfer_id', $c->transfer_id)->delete();
        } else {
            $c->delete();
        }
        return response()->json(['success' => true]);
    }

    private function bukuMilikSaya($bukuId): void
    {
        Buku::where('user_id', auth()->id())->findOrFail($bukuId);
    }

    // Tanggal dari form + jam sekarang. Kosong = sekarang.
    private function gabungWaktu(?string $tanggal): Carbon
    {
        return $tanggal
            ? Carbon::parse($tanggal)->setTime(now()->hour, now()->minute, now()->second)
            : now();
    }
}
