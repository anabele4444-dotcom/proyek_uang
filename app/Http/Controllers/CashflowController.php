<?php

namespace App\Http\Controllers;

use App\Models\Cashflow;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CashflowController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'bulan' => 'nullable|integer|between:1,12',
            'tahun' => 'nullable|integer|between:2000,2100',
        ]);

        $uid   = auth()->id();
        $awal  = Carbon::create((int) $request->query('tahun', now()->year), (int) $request->query('bulan', now()->month), 1)->startOfMonth();
        $akhir = $awal->copy()->endOfMonth();

        $bulanIni = fn () => Cashflow::where('user_id', $uid)->whereBetween('dates_time', [$awal, $akhir]);

        $masuk  = (float) $bulanIni()->where('status', 'income')->sum('total');
        $keluar = (float) $bulanIni()->where('status', 'outcome')->sum('total');

        $saldoTotal = (float) Cashflow::where('user_id', $uid)->where('status', 'income')->sum('total')
                    - (float) Cashflow::where('user_id', $uid)->where('status', 'outcome')->sum('total');

        $perKategori = $bulanIni()->where('status', 'outcome')
            ->selectRaw('kategori, SUM(total) AS jumlah')
            ->groupBy('kategori')->orderByDesc('jumlah')->get()
            ->map(fn ($r) => [
                'kategori' => $r->kategori,
                'jumlah'   => (float) $r->jumlah,
                'persen'   => $keluar > 0 ? round($r->jumlah * 100 / $keluar) : 0,
            ]);

        $riwayat = $bulanIni()->orderByDesc('dates_time')->orderByDesc('id')->get()
            ->map(fn ($c) => [
                'id'       => $c->id,
                'status'   => $c->status,
                'kategori' => $c->kategori,
                'total'    => $c->total,
                'tanggal'  => $c->dates_time->format('Y-m-d'),
                'catatan'  => $c->catatan,
            ]);

        return [
            'masuk'        => $masuk,
            'keluar'       => $keluar,
            'saldo'        => $masuk - $keluar,
            'saldo_total'  => $saldoTotal,
            'per_kategori' => $perKategori,
            'riwayat'      => $riwayat,
        ];
    }

    public function store(Request $request)
    {
        $status = $request->validate(['status' => 'required|in:income,outcome'])['status'];

        $v = $request->validate([
            'kategori' => ['required', Rule::in(Cashflow::KATEGORI[$status])],
            'total'    => 'required|numeric|min:1|max:9999999999',
            'catatan'  => 'nullable|string|max:100',
        ]);

        $c = Cashflow::create($v + [
            'user_id'    => auth()->id(),
            'status'     => $status,
            'dates_time' => now(),
        ]);

        return response()->json(['success' => true, 'id' => $c->id], 201);
    }

    public function update(Request $request, $id)
    {
        $c = Cashflow::where('user_id', auth()->id())->findOrFail($id);

        $v = $request->validate([
            'kategori' => ['required', Rule::in(Cashflow::KATEGORI[$c->status])],
            'total'    => 'required|numeric|min:1|max:9999999999',
            'catatan'  => 'nullable|string|max:100',
            'tanggal'  => 'nullable|date',
        ]);

        if (!empty($v['tanggal'])) {
            $v['dates_time'] = Carbon::parse($v['tanggal'])->setTimeFrom($c->dates_time);
        }
        unset($v['tanggal']);

        $c->update($v);
        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        Cashflow::where('user_id', auth()->id())->findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }
}