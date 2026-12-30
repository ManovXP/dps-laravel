<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Aspirasi;
use App\Models\KesanPesan;
use App\Models\Mading;
use App\Models\ProgramKerja;
use App\Models\StrukturPengurus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Database\Seeders\DpsEventSeeder;
use Tests\TestCase;

class QualityCheckFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_mading_accepts_short_text_and_publishes_with_integer_expiry_days(): void
    {
        DB::table('kategori_kontens')->insert([
            'jenis' => 'mading',
            'nama' => 'Informasi',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $admin = $this->createUser('admin');

        $this->actingAs($admin)
            ->post(route('mading.store'), [
                'judul' => 'Info',
                'isi' => 'Singkat',
                'kategori' => 'Informasi',
            ])
            ->assertRedirect(route('mading.index'));

        $mading = Mading::firstOrFail();
        $this->actingAs($admin)
            ->post(route('admin.mading.review', $mading), [
                'aksi' => 'terbit',
                'masa_tayang' => '30',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame('terbit', $mading->fresh()->status);
        $this->assertEqualsWithDelta(30, now()->diffInDays($mading->fresh()->expires_at), 1);
    }

    public function test_admin_can_open_pengurus_and_pembina_modules(): void
    {
        $admin = $this->createUser('admin');

        $this->actingAs($admin)
            ->get(route('pembina.index'))
            ->assertOk();
        $this->get(route('pembina.riwayat'))->assertOk();
        $this->get(route('proker.manage'))->assertOk();
        $this->get(route('mading.index'))->assertOk();
        $this->get(route('struktur.manage'))->assertOk();
        $this->get(route('admin.mading'))->assertOk();
        $this->get(route('galeri.manage'))->assertOk();
        $this->get(route('events.manage'))->assertOk();
        $this->get(route('kesan-pesan.manage'))->assertOk();
    }

    public function test_admin_can_edit_and_delete_published_mading_from_mading_list(): void
    {
        $admin = $this->createUser('admin');
        Storage::fake('public');
        Storage::disk('public')->put('mading/cover.jpg', 'cover');
        DB::table('kategori_kontens')->insert([
            'jenis' => 'mading',
            'nama' => 'Informasi',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $mading = Mading::create([
            'judul' => 'Mading Terbit',
            'isi' => 'Konten yang sudah dipublikasikan.',
            'kategori' => 'Informasi',
            'gambar' => 'mading/cover.jpg',
            'status' => 'terbit',
            'submitted_by' => $admin->id,
            'published_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('mading.index'))
            ->assertOk()
            ->assertSee(route('mading.edit', $mading), false)
            ->assertSee('Yakin ingin menghapus mading ini?', false);

        $this->get(route('mading.edit', $mading))
            ->assertOk()
            ->assertSee('Edit konten')
            ->assertSee('Simpan Perubahan');

        $this->put(route('mading.update', $mading), [
            'judul' => 'Mading Terbit Diperbarui',
            'isi' => 'Konten terbaru yang sudah dipublikasikan.',
            'kategori' => 'Informasi',
        ])->assertSessionHas('success', 'Mading berhasil diperbarui.');

        $this->assertDatabaseHas('madings', [
            'id' => $mading->id,
            'judul' => 'Mading Terbit Diperbarui',
            'status' => 'terbit',
        ]);

        $this->delete(route('mading.destroy', $mading))
            ->assertRedirect(route('mading.index'))
            ->assertSessionHas('success', 'Mading berhasil dihapus.');

        $this->assertDatabaseMissing('madings', ['id' => $mading->id]);
        Storage::disk('public')->assertMissing('mading/cover.jpg');
    }

    public function test_admin_can_delete_a_backup_file_and_its_history_record(): void
    {
        $admin = $this->createUser('admin');
        $filename = 'dps-backup-test-' . bin2hex(random_bytes(8)) . '.sql';
        $directory = storage_path('app/backups');
        File::ensureDirectoryExists($directory);
        $path = $directory . DIRECTORY_SEPARATOR . $filename;
        File::put($path, '-- test backup');

        DB::table('backups')->insert([
            'nama_file' => $filename,
            'status' => 'Berhasil',
            'created_by' => $admin->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        try {
            $this->actingAs($admin)
                ->delete(route('admin.backup.destroy', $filename))
                ->assertSessionHas('success', 'File backup berhasil dihapus.');

            $this->assertDatabaseMissing('backups', ['nama_file' => $filename]);
            $this->assertFileDoesNotExist($path);
        } finally {
            File::delete($path);
        }
    }

    public function test_backup_history_is_retained_when_its_file_is_missing(): void
    {
        $admin = $this->createUser('admin');
        $filename = 'dps-backup-missing-' . bin2hex(random_bytes(8)) . '.sql';

        DB::table('backups')->insert([
            'nama_file' => $filename,
            'status' => 'Berhasil',
            'created_by' => $admin->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.backup.destroy', $filename))
            ->assertSessionHas('error', 'File backup tidak ditemukan.');

        $this->assertDatabaseHas('backups', ['nama_file' => $filename]);
    }

    public function test_program_kerja_edit_route_loads_the_existing_record(): void
    {
        $admin = $this->createUser('admin');
        $proker = ProgramKerja::create([
            'nama' => 'Forum Aspirasi',
            'tujuan' => 'Mendengar masukan siswa',
            'is_published' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('proker.edit', $proker))
            ->assertOk()
            ->assertSee('Edit program kerja')
            ->assertSee('Forum Aspirasi')
            ->assertSee('Simpan Perubahan');
    }

    public function test_public_pages_render_hierarchy_and_feedback_rating(): void
    {
        $event = Event::create(['nama' => 'Forum Aspirasi Siswa']);
        ProgramKerja::create([
            'nama' => 'Program Terdekat',
            'tanggal_mulai' => today()->addDays(2),
            'is_published' => true,
        ]);
        StrukturPengurus::create([
            'nama' => 'Ketua DPS',
            'jabatan' => 'Ketua',
            'level' => 1,
            'urutan' => 1,
        ]);
        KesanPesan::create([
            'event_id' => $event->id,
            'nama' => 'Siswa',
            'rating' => 4,
            'kesan' => 'Kegiatan yang berkesan.',
            'pesan' => 'Teruskan kegiatan ini.',
            'is_approved' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Ketua DPS')
            ->assertSee('Sangat Baik')
            ->assertSee('★★★★☆');
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Ketua DPS');
        $this->get(route('event.form'))
            ->assertOk()
            ->assertSee('Kurang Baik')
            ->assertSee('Sangat Baik')
            ->assertSee('Forum Aspirasi Siswa');
        $this->get(route('proker'))
            ->assertOk()
            ->assertSee('data-days', false)
            ->assertSee('Hari');
    }

    public function test_structure_members_require_the_matching_level_and_commission(): void
    {
        $admin = $this->createUser('admin');

        $this->actingAs($admin)
            ->post(route('struktur.store'), [
                'nama' => 'Ketua Komisi Danus',
                'jabatan' => 'Ketua Komisi',
                'komisi' => 'Komisi 1 - Danus',
                'level' => 3,
                'urutan' => 1,
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('struktur_pengurus', [
            'nama' => 'Ketua Komisi Danus',
            'jabatan' => 'Ketua Komisi',
            'komisi' => 'Komisi 1 - Danus',
            'level' => 3,
        ]);

        $this->post(route('struktur.store'), [
            'nama' => 'Anggota Tanpa Komisi',
            'jabatan' => 'Anggota',
            'level' => 4,
            'urutan' => 2,
        ])->assertSessionHasErrors('komisi');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Komisi 1 - Danus')
            ->assertSee('Ketua Komisi Danus');

        $this->get(route('struktur.manage'))
            ->assertOk()
            ->assertSee('data-crop-canvas', false)
            ->assertSee('Pilih komisi');
    }

    public function test_created_event_appears_in_the_public_feedback_form(): void
    {
        $admin = $this->createUser('admin');

        $this->actingAs($admin)
            ->post(route('events.store'), [
                'nama' => 'Forum Siswa Baru',
                'deskripsi' => 'Forum terbuka untuk siswa.',
            ])
            ->assertSessionHasNoErrors();

        $this->get(route('event.form'))
            ->assertOk()
            ->assertSee('Forum Siswa Baru');
    }

    public function test_default_events_are_seeded_for_the_public_feedback_form(): void
    {
        $this->seed(DpsEventSeeder::class);

        $this->get(route('event.form'))
            ->assertOk()
            ->assertSee('Rapat Kerja DPS')
            ->assertSee('Forum Aspirasi Siswa')
            ->assertSee('LDKS &amp; Pelatihan Kepemimpinan', false)
            ->assertSee('Evaluasi Program Kerja Semester');
    }

    public function test_pengurus_can_edit_and_submit_a_revised_recap_separately(): void
    {
        $pengurus = $this->createUser('pengurus');
        $aspirasi = Aspirasi::create([
            'tracking_hash' => hash('sha256', 'DPS-26-RECAP'),
            'kelas' => 'X A',
            'kategori' => 'Fasilitas',
            'isi' => 'Mohon perbaiki fasilitas kelas.',
            'status' => 'Diterima',
            'submitted_at' => now(),
        ]);

        $this->actingAs($pengurus)
            ->patch(route('aspirasi.update', $aspirasi), [
                'status' => 'Diproses',
                'rekap' => 'Perbaikan sudah dijadwalkan.',
            ])
            ->assertSessionHasNoErrors();

        $this->post(route('aspirasi.recap', $aspirasi))
            ->assertSessionHasNoErrors();
        $this->assertNotNull($aspirasi->fresh()->rekap_submitted_at);

        $this->get(route('aspirasi.index'))
            ->assertOk()
            ->assertDontSee('Ajukan Rekap ke Pembina');
    }

    private function createUser(string $role): User
    {
        return User::create([
            'name' => ucfirst($role),
            'username' => $role,
            'password' => Hash::make('password123'),
            'role' => $role,
            'is_active' => true,
        ]);
    }
}
