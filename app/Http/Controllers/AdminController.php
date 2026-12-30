<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Mading;
use App\Models\ProgramKerja;
use App\Models\User;
use App\Models\AktivitasLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class AdminController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        if ($user->role === 'pembina') {
            return redirect()->route('pembina.index');
        }

        if ($user->role === 'admin') {
            return redirect()->route('admin.index');
        }

        return view('dashboard.pengurus', [
            'aspirasis' => Aspirasi::latest()->take(8)->get(),
            'madings' => Mading::where('submitted_by', Auth::id())->latest()->take(5)->get(),
            'prokers' => ProgramKerja::latest()->take(5)->get(),
            'counts' => $this->counts(),
        ]);
    }

    public function index()
    {
        return view('dashboard.admin', [
            'counts' => $this->counts(),
            'users' => User::latest()->get(),
            'aspirasis' => Aspirasi::latest()->take(6)->get(),
            'pendingMadings' => Mading::where('status', 'menunggu')->latest()->take(6)->get(),
        ]);
    }

    public function activityLog()
    {
        return view('admin.activity-log', [
            'logs' => AktivitasLog::with('user')->latest()->paginate(20),
        ]);
    }

    public function users()
    {
        return view('admin.users', ['users' => User::latest()->paginate(15)]);
    }

    public function userSave(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'username' => 'required|string|max:60|unique:users,username',
            'role' => 'required|in:pengurus,admin,pembina',
            'jabatan' => 'nullable|string|max:100',
            'password' => 'required|string|min:8',
        ]);
        User::create([...$data, 'is_active' => true]);
        AktivitasLog::record('Akun pengguna dibuat', $data['username']);

        return back()->with('success', 'Akun berhasil dibuat.');
    }

    public function userUpdate(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'username' => 'required|string|max:60|unique:users,username,' . $user->id,
            'role' => 'required|in:pengurus,admin,pembina',
            'jabatan' => 'nullable|string|max:100',
            'password' => 'nullable|string|min:8',
        ]);

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        unset($data['password']);
        $user->update($data);
        AktivitasLog::record('Akun pengguna diperbarui', $user->username);

        return back()->with('success', 'Data akun berhasil diperbarui.');
    }

    public function userToggle(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Akun yang sedang digunakan tidak dapat dinonaktifkan.');
        }

        $user->update(['is_active' => ! $user->is_active]);
        AktivitasLog::record('Status akun diperbarui', $user->username);

        return back()->with('success', 'Status akun diperbarui.');
    }

    public function categories()
    {
        return view('admin.categories', [
            'categories' => DB::table('kategori_kontens')->orderBy('jenis')->orderBy('nama')->get(),
        ]);
    }

    public function categorySave(Request $request)
    {
        $data = $request->validate([
            'jenis' => 'required|in:aspirasi,mading',
            'nama' => 'required|string|max:100',
        ]);
        DB::table('kategori_kontens')->insert([
            ...$data,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function categoryUpdate(Request $request, int $category)
    {
        $data = $request->validate([
            'jenis' => 'required|in:aspirasi,mading',
            'nama' => 'required|string|max:100',
        ]);
        DB::table('kategori_kontens')->where('id', $category)->update([
            ...$data,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Kategori diperbarui.');
    }

    public function categoryDelete(int $category)
    {
        DB::table('kategori_kontens')->where('id', $category)->delete();

        return back()->with('success', 'Kategori dihapus.');
    }

    public function backup()
    {
        return view('admin.backup', [
            'backups' => DB::table('backups')->latest()->paginate(15),
        ]);
    }

    public function createBackup()
    {
        $directory = storage_path('app/backups');
        File::ensureDirectoryExists($directory);

        $name = 'dps-backup-' . now()->format('Ymd-His') . '.sql';
        $path = $directory . DIRECTORY_SEPARATOR . $name;
        $tables = [
            'users',
            'aspirasis',
            'program_kerjas',
            'madings',
            'galeris',
            'events',
            'kesan_pesans',
            'kategori_kontens',
            'struktur_pengurus',
        ];

        $out = "-- DPS SMAIT Nurul Fikri backup\n";
        $out .= "SET FOREIGN_KEY_CHECKS=0;\n";

        foreach ($tables as $table) {
            if (! DB::getSchemaBuilder()->hasTable($table)) {
                continue;
            }
            $rows = DB::table($table)->get();
            $out .= "\n-- Table: {$table}\n";
            foreach ($rows as $row) {
                $values = (array) $row;
                $columns = array_keys($values);
                $quoted = array_map(
                    fn ($value) => $value === null ? 'NULL' : DB::getPdo()->quote((string) $value),
                    array_values($values)
                );
                $out .= 'INSERT INTO `' . $table . '` (`' .
                    implode('`, `', $columns) . '`) VALUES (' .
                    implode(',', $quoted) . ");\n";
            }
        }

        $out .= "SET FOREIGN_KEY_CHECKS=1;\n";
        file_put_contents($path, $out);

        DB::table('backups')->insert([
            'nama_file' => $name,
            'status' => 'Berhasil',
            'created_by' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        AktivitasLog::record('Backup database dibuat', $name);

        return back()->with('success', 'Backup berhasil dibuat di storage/app/backups.');
    }

    public function downloadBackup(string $name)
    {
        abort_unless(
            DB::table('backups')->where('nama_file', $name)->exists()
            && preg_match('/\A[a-zA-Z0-9_.-]+\.sql\z/', $name),
            404
        );

        $path = storage_path('app/backups/' . $name);
        abort_unless(File::exists($path), 404);

        return response()->download($path, $name);
    }

    public function destroyBackup(string $filename)
    {
        $safeFilename = basename($filename);
        if (
            $safeFilename !== $filename
            || ! preg_match('/\A[A-Za-z0-9][A-Za-z0-9._-]*\.sql\z/', $safeFilename)
        ) {
            return back()->with('error', 'Nama file backup tidak valid.');
        }

        $backup = DB::table('backups')->where('nama_file', $safeFilename)->first();
        if (! $backup) {
            return back()->with('error', 'File backup tidak ditemukan.');
        }

        $directory = realpath(storage_path('app/backups'));
        if ($directory === false) {
            return back()->with('error', 'File backup tidak ditemukan.');
        }

        $candidatePath = $directory . DIRECTORY_SEPARATOR . $safeFilename;
        $path = realpath($candidatePath);
        if (
            $path === false
            || dirname($path) !== $directory
            || \is_link($candidatePath)
            || ! File::isFile($path)
        ) {
            return back()->with('error', 'File backup tidak ditemukan.');
        }

        if (! File::delete($candidatePath)) {
            return back()->with('error', 'File backup gagal dihapus.');
        }

        DB::table('backups')->where('nama_file', $safeFilename)->delete();
        AktivitasLog::record('Backup database dihapus', $safeFilename);

        return back()->with('success', 'File backup berhasil dihapus.');
    }

    private function counts(): array
    {
        return [
            'aspirasi' => Aspirasi::count(),
            'diproses' => Aspirasi::where('status', 'Diproses')->count(),
            'mading' => Mading::where('status', 'menunggu')->count(),
            'proker' => ProgramKerja::count(),
        ];
    }
}
