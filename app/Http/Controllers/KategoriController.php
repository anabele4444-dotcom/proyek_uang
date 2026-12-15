<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    // GET /kategori
    public function index()
    {
        return Kategori::where('user_id', auth()->id())->orderBy('id')->get(['id', 'tipe', 'nama']);
    }

    // POST /kategori   {tipe, nama}
    public function store(Request $request)
    {
        $valid = $request->validate([
            'tipe' => 'required|in:income,outcome',
            'nama' => ['required', 'string', 'max:30',
                Rule::unique('kategori')->where(fn ($q) => $q
                    ->where('user_id', auth()->id())
                    ->where('tipe', $request->input('tipe')))],
        ]);
        $valid['user_id'] = auth()->id();
        return response()->json(Kategori::create($valid)->only('id', 'tipe', 'nama'), 201);
    }

    // DELETE /kategori/{id}  (catatan lama tetap menyimpan teks kategorinya)
    public function destroy($id)
    {
        Kategori::where('user_id', auth()->id())->findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }
}
