<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Montir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MontirController extends Controller
{
    private function rules(): array
    {
        return [
            'nama'         => 'required|string|max:255',
            'spesialisasi' => 'nullable|string|max:100',
            'no_hp'        => 'nullable|string|max:20',
            'status'       => 'required|in:aktif,libur',
            'foto'         => 'nullable|image|max:5120',
        ];
    }

    public function index(Request $request)
    {
        $montirs = Montir::when($request->search, function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            })
            ->latest()
            ->paginate(10);

        return view('admin.montir', compact('montirs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('montir', 'public');
        }

        Montir::create($validated);

        return back()->with('success', __('montir.msg_created'));
    }

    public function update(Request $request, Montir $montir)
    {
        $validated = $request->validate($this->rules());

        if ($request->hasFile('foto')) {
            if ($montir->foto) {
                Storage::disk('public')->delete($montir->foto);
            }
            $validated['foto'] = $request->file('foto')->store('montir', 'public');
        }

        $montir->update($validated);

        return back()->with('success', __('montir.msg_updated'));
    }

    public function destroy(Montir $montir)
    {
        if ($montir->foto) {
            Storage::disk('public')->delete($montir->foto);
        }

        $montir->delete();

        return back()->with('success', __('montir.msg_deleted'));
    }
}