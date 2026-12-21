<?php

namespace App\Http\Controllers;

use App\Models\ProgramKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProkerController extends Controller
{
    public function manage()
    {
        return view('proker.manage', [
            'prokers' => ProgramKerja::latest()->paginate(12),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateProker($request);
        if ($request->hasFile('dokumentasi')) {
            $data['dokumentasi'] = $request->file('dokumentasi')->store('proker', 'public');
        }
        $data['is_published'] = $request->boolean('is_published');
        ProgramKerja::create($data);

        return back()->with('success', 'Program kerja ditambahkan.');
    }

    public function update(Request $request, ProgramKerja $proker)
    {
        $data = $this->validateProker($request);
        if ($request->hasFile('dokumentasi')) {
            if ($proker->dokumentasi) {
                Storage::disk('public')->delete($proker->dokumentasi);
            }
            $data['dokumentasi'] = $request->file('dokumentasi')->store('proker', 'public');
        }
        $data['is_published'] = $request->boolean('is_published');
        $proker->update($data);

        return back()->with('success', 'Program kerja diperbarui.');
    }

    public function destroy(ProgramKerja $proker)
    {
        if ($proker->dokumentasi) {
            Storage::disk('public')->delete($proker->dokumentasi);
        }
        $proker->delete();

        return back()->with('success', 'Program kerja dihapus.');
    }

    public function toggle(ProgramKerja $proker)
    {
        $proker->update(['is_published' => ! $proker->is_published]);

        return back()->with('success', 'Status publikasi diperbarui.');
    }

    private function validateProker(Request $request): array
    {
        return $request->validate([
            'nama' => 'required|string|max:180',
            'latar_belakang' => 'nullable|string',
            'tujuan' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'dokumentasi' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'anggaran' => 'nullable|numeric|min:0',
            'evaluasi' => 'nullable|string',
        ]);
    }
}
