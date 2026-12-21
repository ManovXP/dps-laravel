<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function manage()
    {
        return view('galeri.manage', [
            'galeris' => Galeri::latest()->paginate(12),
        ]);
    }

    public function upload(Request $request)
    {
        $data = $this->validateGallery($request);
        $data['file'] = $request->file('file')->store('galeri', 'public');
        Galeri::create($data);

        return back()->with('success', 'Dokumentasi berhasil diunggah.');
    }

    public function update(Request $request, Galeri $galeri)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:180',
            'deskripsi' => 'nullable|string',
            'tanggal_kegiatan' => 'nullable|date',
        ]);

        if ($request->hasFile('file')) {
            $request->validate([
                'file' => 'required|file|mimes:jpg,jpeg,png,webp,mp4|max:25600',
            ]);
            Storage::disk('public')->delete($galeri->file);
            $data['file'] = $request->file('file')->store('galeri', 'public');
        }

        $galeri->update($data);

        return back()->with('success', 'Dokumentasi diperbarui.');
    }

    public function destroy(Galeri $galeri)
    {
        Storage::disk('public')->delete($galeri->file);
        $galeri->delete();

        return back()->with('success', 'Dokumentasi dihapus.');
    }

    private function validateGallery(Request $request): array
    {
        return $request->validate([
            'judul' => 'required|string|max:180',
            'deskripsi' => 'nullable|string',
            'tanggal_kegiatan' => 'nullable|date',
            'file' => 'required|file|mimes:jpg,jpeg,png,webp,mp4|max:25600',
        ]);
    }
}
