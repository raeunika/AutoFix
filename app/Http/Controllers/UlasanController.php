<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function store(Request $request, Produk $produk)
    {
        $data = $request->validate([
            'rating'   => ['required', 'integer', 'between:1,5'],
            'komentar' => ['nullable', 'string', 'max:1000'],
        ]);

        $produk->ulasan()->updateOrCreate(
            ['user_id' => auth()->id()],
            $data
        );

        $produk->perbaruiRating();

        return redirect()
            ->to(route('produk.show', $produk->id) . '#ulasan')
            ->with('success', __('detail.ulasan_tersimpan'));
    }

    public function destroy(Produk $produk)
    {
        $produk->ulasan()->where('user_id', auth()->id())->delete();

        $produk->perbaruiRating();

        return redirect()->to(route('produk.show', $produk->id) . '#ulasan');
    }
}