<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Galeri;
use App\Models\Mading;
use App\Models\ProgramKerja;
use App\Models\StrukturPengurus;
use App\Models\KesanPesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    public function home()
    {
        return view('public.home', [
            'prokers' => ProgramKerja::where('is_published', true)->latest()->take(4)->get(),
            'madings' => Mading::where('status', 'terbit')
                ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
                ->latest()
                ->take(3)
                ->get(),
            'galeris' => Galeri::latest()->take(6)->get(),
            'feedbacks' => KesanPesan::where('is_approved', true)->with('event')->latest()->take(6)->get(),
            'pengurus' => StrukturPengurus::orderBy('urutan')->get(),
            'nearestProker' => ProgramKerja::where('is_published', true)
                ->whereDate('tanggal_mulai', '>=', now()->toDateString())
                ->orderBy('tanggal_mulai')
                ->first(),
        ]);
    }

    public function proker()
    {
        return view('public.proker', [
            'prokers' => ProgramKerja::where('is_published', true)->latest()->get(),
            'nearestProker' => ProgramKerja::where('is_published', true)
                ->whereDate('tanggal_mulai', '>=', now()->toDateString())
                ->orderBy('tanggal_mulai')
                ->first(),
        ]);
    }

    public function galeri(Request $request)
    {
        $madings = Mading::where('status', 'terbit')
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->when($request->filled('kategori'), fn ($query) => $query->where('kategori', $request->string('kategori')))
            ->when($request->filled('q'), fn ($query) => $query->where(function ($search) use ($request) {
                $search->where('judul', 'like', '%' . $request->string('q') . '%')
                    ->orWhere('isi', 'like', '%' . $request->string('q') . '%');
            }))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('public.galeri', [
            'galeris' => Galeri::latest()->get(),
            'madings' => $madings,
            'categories' => Mading::where('status', 'terbit')->distinct()->pluck('kategori'),
        ]);
    }

    public function lapor()
    {
        return view('public.lapor', [
            'categories' => DB::table('kategori_kontens')->where('jenis', 'aspirasi')->pluck('nama'),
        ]);
    }

    public function eventForm()
    {
        return view('public.event', [
            'events' => Event::orderByDesc('tanggal')->get(),
            'approvedFeedback' => KesanPesan::where('is_approved', true)->with('event')->latest()->get(),
        ]);
    }

    public function about()
    {
        return view('public.about', [
            'pengurus' => StrukturPengurus::orderBy('urutan')->get(),
        ]);
    }
}
