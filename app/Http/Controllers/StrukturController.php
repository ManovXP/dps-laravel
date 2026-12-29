<?php

namespace App\Http\Controllers;

use App\Models\StrukturPengurus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StrukturController extends Controller
{
    public function manage()
    {
        return view('admin.struktur', [
            'pengurus' => StrukturPengurus::orderBy('urutan')->paginate(20),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:120',
            'jabatan' => 'required|string|max:120',
            'divisi' => 'nullable|string|max:120',
            'komisi' => ['nullable', 'string', 'required_if:level,3', 'required_if:level,4', Rule::in(StrukturPengurus::COMMISSIONS)],
            'level' => 'required|integer|min:1|max:4',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'urutan' => 'required|integer|min:0',
        ]);
        $data['divisi'] = $data['komisi'] ?? $data['divisi'] ?? null;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('struktur', 'public');
        }
        StrukturPengurus::create($data);

        return back()->with('success', 'Struktur pengurus ditambahkan.');
    }

    public function update(Request $request, StrukturPengurus $struktur)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:120',
            'jabatan' => 'required|string|max:120',
            'divisi' => 'nullable|string|max:120',
            'komisi' => ['nullable', 'string', 'required_if:level,3', 'required_if:level,4', Rule::in(StrukturPengurus::COMMISSIONS)],
            'level' => 'required|integer|min:1|max:4',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'urutan' => 'required|integer|min:0',
        ]);
        $data['divisi'] = $data['komisi'] ?? $data['divisi'] ?? null;

        if ($request->hasFile('foto')) {
            if ($struktur->foto) {
                Storage::disk('public')->delete($struktur->foto);
            }
            $data['foto'] = $request->file('foto')->store('struktur', 'public');
        }
        $struktur->update($data);

        return back()->with('success', 'Struktur pengurus diperbarui.');
    }

    public function destroy(StrukturPengurus $struktur)
    {
        if ($struktur->foto) {
            Storage::disk('public')->delete($struktur->foto);
        }
        $struktur->delete();

        return back()->with('success', 'Struktur pengurus dihapus.');
    }
}
