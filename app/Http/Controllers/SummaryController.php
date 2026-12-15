<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Cashflow;
use Illuminate\Http\Request;

class SummaryController extends Controller
{
    // GET /summary?buku_id=1&bulan=12&tahun=2026
    public function index(Request $request)
    {
        $request->validate(['buku_id' => 'required|integer']);
        $uid = auth()->id();
        Buku::where('user_id', $uid)->findOrFail($request->buku_id);

        $bulan = $request->query('bulan', now()->month);
        $tahun = $request->query('tahun', now()->year);

        $semua = fn () => Cashflow::where('user_id', $uid)->where('buku_id', $request->buku_id);

        // Masuk/keluar bulan ini TIDAK menghitung perpindahan antar buku.
        $bulanIni = fn () => $semua()->whereNull('transfer_id')
            ->whereMonth('dates_time', $bulan)->whereYear('dates_time', $tahun);

        $masuk  = (float) $bulanIni()->where('status', 'income')->sum('total');
        $keluar = (float) $bulanIni()->where('status', 'outcome')->sum('total');

        // Saldo seluruh catatan di buku ini (termasuk Pindah), tanpa filter bulan.
        $saldo = (float) $semua()->where('status', 'income')->sum('total')
               - (float) $semua()->where('status', 'outcome')->sum('total');

        $perKategori = $bulanIni()->where('status', 'outcome')
            ->selectRaw('kategori, SUM(total) as jumlah')
            ->groupBy('kategori')->orderByDesc('jumlah')->get()
            ->map(fn ($r) => [
                'kategori' => $r->kategori,
                'jumlah'   => (float) $r->jumlah,
                'persen'   => $keluar > 0 ? round($r->jumlah * 100 / $keluar, 1) : 0,
            ]);

        return [
            'masuk'        => $masuk,
            'keluar'       => $keluar,
            'selisih'      => $masuk - $keluar,
            'saldo'        => $saldo,
            'per_kategori' => $perKategori,
        ];
    }
}
