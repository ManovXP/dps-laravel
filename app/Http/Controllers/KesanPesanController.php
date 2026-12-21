<?php

namespace App\Http\Controllers;

use App\Models\KesanPesan;
use Illuminate\Http\Request;

class KesanPesanController extends Controller
{
    public function index()
    {
        return view('admin.kesan-pesan', [
            'feedback' => KesanPesan::with('event')->latest()->paginate(15),
        ]);
    }

    public function toggle(KesanPesan $kesanPesan)
    {
        $kesanPesan->update(['is_approved' => ! $kesanPesan->is_approved]);

        return back()->with('success', 'Status moderasi diperbarui.');
    }

    public function destroy(KesanPesan $kesanPesan)
    {
        $kesanPesan->delete();

        return back()->with('success', 'Kesan dan pesan dihapus.');
    }
}
