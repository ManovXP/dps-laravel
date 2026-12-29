<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\AktivitasLog;
use App\Models\KesanPesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class AspirasiController extends Controller
{
    private const CLASSES = [
        'X A', 'X B', 'X C',
        'XI A', 'XI B', 'XI C',
        'XII A', 'XII B', 'XII C',
    ];

    public function submit(Request $request)
    {
        $data = $request->validate([
            'kelas' => ['required', 'string', Rule::in(self::CLASSES)],
            'kategori' => [
                'required',
                'string',
                'max:100',
                Rule::exists('kategori_kontens', 'nama')->where(fn ($query) => $query->where('jenis', 'aspirasi')),
            ],
            'isi' => 'required|string|min:10|max:5000',
        ]);

        $code = 'DPS-' . now()->format('y') . '-' . Str::upper(Str::random(6));
        $aspirasi = Aspirasi::create([
            ...$data,
            'tracking_hash' => hash('sha256', $code),
            'status' => 'Diterima',
            'submitted_at' => now(),
        ]);

        return view('aspirasi.success', ['code' => $code, 'aspirasi' => $aspirasi]);
    }

    public function statusForm()
    {
        return view('aspirasi.status');
    }

    public function status(Request $request)
    {
        $request->validate(['kode' => 'required|string']);
        $aspirasi = Aspirasi::where(
            'tracking_hash',
            hash('sha256', strtoupper(trim($request->kode)))
        )->first();

        return view('aspirasi.status', ['aspirasi' => $aspirasi, 'searched' => true]);
    }

    public function feedback(Request $request)
    {
        $data = $request->validate([
            'kategori' => 'required|string|in:Kegiatan DPS,Pelayanan DPS,Kinerja Pengurus,Lainnya',
            'event_id' => 'nullable|required_if:kategori,Kegiatan DPS|exists:events,id',
            'nama' => 'nullable|string|max:100',
            'rating' => 'required|integer|min:1|max:4',
            'kesan' => 'nullable|string|max:2000',
            'pesan' => 'required|string|min:3|max:2000',
        ]);

        KesanPesan::create($data);

        return back()->with('success', 'Terima kasih! Kesan dan pesanmu sudah dikirim untuk ditinjau.');
    }

    public function index(Request $request)
    {
        $aspirasis = Aspirasi::query()
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('kategori'), fn ($query) => $query->where('kategori', $request->string('kategori')))
            ->when($request->filled('kelas'), fn ($query) => $query->where('kelas', 'like', '%' . $request->string('kelas') . '%'))
            ->when($request->filled('tanggal_dari'), fn ($query) => $query->whereDate('submitted_at', '>=', $request->date('tanggal_dari')))
            ->when($request->filled('tanggal_sampai'), fn ($query) => $query->whereDate('submitted_at', '<=', $request->date('tanggal_sampai')))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('dashboard.aspirasi', [
            'aspirasis' => $aspirasis,
            'categories' => DB::table('kategori_kontens')->where('jenis', 'aspirasi')->pluck('nama'),
        ]);
    }

    public function update(Request $request, Aspirasi $aspirasi)
    {
        if ($aspirasi->approved_at !== null || $aspirasi->status === 'Disampaikan') {
            abort(403, 'Aspirasi yang sudah di-ACC atau disampaikan tidak dapat diubah Pengurus.');
        }

        $data = $request->validate([
            'status' => 'required|in:Diterima,Diproses',
            'rekap' => 'nullable|string|max:5000',
        ]);
        $aspirasi->update($data);
        AktivitasLog::record('Aspirasi diperbarui', 'Aspirasi #' . $aspirasi->id);

        return back()->with('success', 'Data aspirasi diperbarui.');
    }

    public function sendRecap(Aspirasi $aspirasi)
    {
        if ($aspirasi->approved_at !== null || $aspirasi->status === 'Disampaikan') {
            abort(403, 'Aspirasi yang sudah di-ACC atau disampaikan tidak dapat diajukan ulang.');
        }

        if ($aspirasi->status !== 'Diproses') {
            return back()->with('error', 'Aspirasi harus berstatus Diproses sebelum diajukan.');
        }

        $aspirasi->update([
            'rekap' => $aspirasi->rekap ?: $aspirasi->isi,
            'revision_note' => null,
            'rekap_submitted_at' => now(),
        ]);

        return back()->with('success', 'Rekap siap ditinjau Pembina.');
    }

    public function finalize(Request $request, Aspirasi $aspirasi)
    {
        abort_unless($aspirasi->approved_at, 403, 'Rekap harus di-ACC Pembina terlebih dahulu.');

        $data = $request->validate([
            'progres' => 'required|string|max:3000',
            'evaluasi' => 'required|string|max:3000',
            'catatan' => 'nullable|string|max:3000',
        ]);
        $aspirasi->update([...$data, 'status' => 'Disampaikan']);
        AktivitasLog::record('Hasil aspirasi dipublikasikan', 'Aspirasi #' . $aspirasi->id);

        return back()->with('success', 'Hasil tindak lanjut telah dipublikasikan.');
    }
}
