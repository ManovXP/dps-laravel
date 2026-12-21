<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\AktivitasLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembinaController extends Controller
{
    public function index()
    {
        $queue = Aspirasi::where('status', 'Diproses')
            ->whereNotNull('rekap_submitted_at')
            ->whereNull('approved_at')
            ->whereNull('revision_note')
            ->latest();

        return view('pembina.index', [
            'aspirasis' => (clone $queue)->paginate(12),
            'pendingCount' => (clone $queue)->count(),
            'approvedCount' => Aspirasi::whereNotNull('approved_at')->count(),
            'revisionCount' => Aspirasi::whereNotNull('revision_note')->count(),
            'deliveredCount' => Aspirasi::where('status', 'Disampaikan')->count(),
        ]);
    }

    public function history()
    {
        return view('pembina.history', [
            'aspirasis' => Aspirasi::whereNotNull('rekap_submitted_at')
                ->where(fn ($query) => $query->whereNotNull('approved_at')->orWhereNotNull('revision_note'))
                ->latest('rekap_submitted_at')
                ->paginate(15),
        ]);
    }

    public function approve(Request $request, Aspirasi $aspirasi)
    {
        abort_if($aspirasi->rekap_submitted_at === null, 403, 'Aspirasi belum memiliki rekap yang dapat ditinjau.');

        $data = $request->validate([
            'aksi' => 'required|in:acc,tolak',
            'catatan' => 'nullable|string|max:2000',
        ]);

        if ($data['aksi'] === 'tolak') {
            $request->validate(['catatan' => 'required|string|min:5']);
            $aspirasi->update([
                'revision_note' => $data['catatan'],
                'approved_at' => null,
                'approved_by' => null,
            ]);
        } else {
            $aspirasi->update([
                'approved_at' => now(),
                'approved_by' => Auth::id(),
                'revision_note' => null,
            ]);
        }
        AktivitasLog::record(
            $data['aksi'] === 'acc' ? 'Pembina ACC rekap' : 'Pembina meminta revisi',
            'Aspirasi #' . $aspirasi->id
        );

        return back()->with('success', $data['aksi'] === 'acc'
            ? 'Rekap aspirasi berhasil di-ACC.'
            : 'Catatan revisi dikirim ke Pengurus.');
    }
}
