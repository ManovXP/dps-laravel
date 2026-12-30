<?php

namespace App\Http\Controllers;

use App\Models\Mading;
use App\Models\AktivitasLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MadingController extends Controller
{
    public function index()
    {
        $madings = Mading::query()->when(Auth::user()->role !== 'admin', fn ($q) => $q->where('submitted_by', Auth::id()))->latest()->paginate(12);

        return view('mading.index', [
            'madings' => $madings,
        ]);
    }

    public function create(?Mading $mading = null)
    {
        return view('mading.form', [
            'mading' => $mading ?: new Mading(),
            'categories' => DB::table('kategori_kontens')->where('jenis', 'mading')->pluck('nama'),
        ]);
    }

    public function edit(Mading $mading)
    {
        abort_unless(
            Auth::id() === $mading->submitted_by || Auth::user()->role === 'admin',
            403
        );

        return $this->create($mading);
    }

    public function store(Request $request)
    {
        $data = $this->validateMading($request);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('mading', 'public');
        }

        $data['submitted_by'] = Auth::id();
        $data['status'] = $request->boolean('save_draft') ? 'draft' : 'menunggu';

        Mading::create($data);

        return redirect()->route('mading.index')
            ->with('success', $data['status'] === 'draft'
                ? 'Mading disimpan sebagai draft.'
                : 'Mading dikirim untuk ditinjau.');
    }

    public function update(Request $request, Mading $mading)
    {
        abort_unless(
            Auth::id() === $mading->submitted_by || Auth::user()->role === 'admin',
            403
        );

        $data = $this->validateMading($request);

        if ($request->hasFile('gambar')) {
            if ($mading->gambar) {
                Storage::disk('public')->delete($mading->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('mading', 'public');
        }

        $data['status'] = $request->boolean('save_draft')
            ? 'draft'
            : ($mading->status === 'terbit' && Auth::user()->role === 'admin' ? 'terbit' : 'menunggu');
        $data['rejection_note'] = null;
        $mading->update($data);

        return redirect()->route('mading.index')
            ->with('success', match ($data['status']) {
                'draft' => 'Perubahan draft disimpan.',
                'terbit' => 'Mading berhasil diperbarui.',
                default => 'Mading dikirim ulang untuk ditinjau.',
            });
    }

    public function destroy(Mading $mading)
    {
        abort_unless(
            Auth::id() === $mading->submitted_by || Auth::user()->role === 'admin',
            403
        );

        if ($mading->gambar) {
            Storage::disk('public')->delete($mading->gambar);
        }
        $mading->delete();

        return back()->with('success', 'Mading berhasil dihapus.');
    }

    public function review()
    {
        return view('admin.mading', [
            'madings' => Mading::with('author')->where('status', 'menunggu')->latest()->get(),
        ]);
    }

    public function decide(Request $request, Mading $mading)
    {
        $data = $request->validate([
            'aksi' => 'required|in:terbit,tolak',
            'catatan' => 'nullable|string|max:1000',
            'masa_tayang' => 'nullable|integer|min:1|max:365',
        ]);

        if ($data['aksi'] === 'terbit') {
            $mading->update([
                'status' => 'terbit',
                'approved_by' => Auth::id(),
                'published_at' => now(),
                'expires_at' => now()->addDays((int) ($data['masa_tayang'] ?? 30)),
                'rejection_note' => null,
            ]);
        } else {
            $request->validate(['catatan' => 'required|string|min:5']);
            $mading->update([
                'status' => 'ditolak',
                'rejection_note' => $data['catatan'],
            ]);
        }
        AktivitasLog::record(
            $data['aksi'] === 'terbit' ? 'Mading diterbitkan' : 'Mading ditolak',
            'Mading #' . $mading->id
        );

        return back()->with('success', 'Keputusan mading disimpan.');
    }

    public function show(Mading $mading)
    {
        abort_unless(
            $mading->status === 'terbit'
            && ($mading->expires_at === null || $mading->expires_at->isFuture()),
            404
        );

        return view('public.mading-detail', ['mading' => $mading]);
    }

    private function validateMading(Request $request): array
    {
        return $request->validate([
            'judul' => 'required|string|max:180',
            'isi' => 'required|string|min:5|max:20000',
            'kategori' => [
                'required',
                'string',
                'max:100',
                Rule::exists('kategori_kontens', 'nama')->where(fn ($query) => $query->where('jenis', 'mading')),
            ],
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'isi.min' => 'Isi mading minimal 5 karakter.',
            'kategori.exists' => 'Kategori mading tidak ditemukan. Periksa kategori di pengaturan Admin.',
            'gambar.image' => 'File dokumentasi harus berupa gambar.',
            'gambar.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);
    }
}
