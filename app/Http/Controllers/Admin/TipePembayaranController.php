<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipePembayaran;
use Illuminate\Http\Request;

class TipePembayaranController extends Controller
{
    public function index()
    {
        $tipePembayarans = TipePembayaran::orderBy('nama')->get();
        return view('admin.pembayaran.index', compact('tipePembayarans'));
    }

    public function create()
    {
        return view('admin.pembayaran.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:tipe_pembayaran,nama'],
        ]);

        TipePembayaran::create($data);

        return redirect()
            ->route('admin.pembayaran.index')
            ->with('success', 'Tipe pembayaran berhasil ditambahkan.');
    }

    public function show(TipePembayaran $tipePembayaran)
    {
        return view('admin.pembayaran.show', compact('tipePembayaran'));
    }

    public function edit(TipePembayaran $tipePembayaran)
    {
        return view('admin.pembayaran.edit', compact('tipePembayaran'));
    }

    public function update(Request $request, TipePembayaran $tipePembayaran)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:tipe_pembayaran,nama,' . $tipePembayaran->id],
        ]);

        $tipePembayaran->update($data);

        return redirect()
            ->route('admin.pembayaran.show', $tipePembayaran->id)
            ->with('success', 'Tipe pembayaran berhasil diperbarui.');
    }

    public function destroy(TipePembayaran $tipePembayaran)
    {
        $tipePembayaran->delete();

        return redirect()
            ->route('admin.pembayaran.index')
            ->with('success', 'Tipe pembayaran berhasil dihapus.');
    }
}
