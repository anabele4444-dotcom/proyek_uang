<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    // GET /buku
    public function index()
    {
        return Buku::where('user_id', auth()->id())->orderBy('id')->get(['id', 'nama']);
    }

    // POST /buku
    public function store(Request $request)
    {
        $valid = $request->validate([
            'nama' => ['required', 'string', 'max:30',
                Rule::unique('buku')->where('user_id', auth()->id())],
        ]);
        $buku = Buku::create(['user_id' => auth()->id(), 'nama' => $valid['nama']]);
        return response()->json($buku->only('id', 'nama'), 201);
    }

    // PUT /buku/{id}  (ganti nama)
    public function update(Request $request, $id)
    {
        $buku = Buku::where('user_id', auth()->id())->findOrFail($id);
        $valid = $request->validate([
            'nama' => ['required', 'string', 'max:30',
                Rule::unique('buku')->where('user_id', auth()->id())->ignore($buku->id)],
        ]);
        $buku->update($valid);
        return $buku->only('id', 'nama');
    }

    // DELETE /buku/{id}  (semua catatan di buku ini ikut terhapus)
    public function destroy($id)
    {
        $buku = Buku::where('user_id', auth()->id())->findOrFail($id);
        if (Buku::where('user_id', auth()->id())->count() <= 1) {
            return response()->json(['message' => 'Minimal harus ada satu buku'], 422);
        }
        $buku->delete();
        return response()->json(['success' => true]);
    }
}
