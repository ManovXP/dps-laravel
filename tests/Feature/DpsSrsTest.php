<?php

namespace Tests\Feature;

use App\Models\Aspirasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DpsSrsTest extends TestCase
{
    use RefreshDatabase;

    public function test_anonymous_aspiration_generates_tracking_hash(): void
    {
        DB::table('kategori_kontens')->insert([
            'jenis' => 'aspirasi',
            'nama' => 'Fasilitas',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->post(route('aspirasi.submit'), [
            'kelas' => 'X A',
            'kategori' => 'Fasilitas',
            'isi' => 'Tolong perbaiki fasilitas perpustakaan dengan segera.',
        ]);

        $response->assertOk();
        $aspirasi = Aspirasi::first();
        $this->assertNotNull($aspirasi);
        $this->assertMatchesRegularExpression('/\A[a-f0-9]{64}\z/', $aspirasi->tracking_hash);
    }

    public function test_status_check_accepts_valid_hash_and_rejects_unknown_code(): void
    {
        $code = 'DPS-26-ABC123';
        Aspirasi::create([
            'tracking_hash' => hash('sha256', $code),
            'kelas' => 'XI B',
            'kategori' => 'Fasilitas',
            'isi' => 'Contoh laporan untuk pengujian.',
            'status' => 'Diterima',
            'submitted_at' => now(),
        ]);

        $this->post(route('status.check'), ['kode' => $code])
            ->assertOk()
            ->assertSee('Diterima');

        $this->post(route('status.check'), ['kode' => 'DPS-26-TIDAKADA'])
            ->assertOk()
            ->assertSee('Kode tidak ditemukan');
    }

    public function test_admin_routes_are_blocked_for_pengurus_and_pembina(): void
    {
        foreach (['pengurus', 'pembina'] as $role) {
            $user = User::create([
                'name' => ucfirst($role),
                'username' => $role,
                'password' => Hash::make('password123'),
                'role' => $role,
                'is_active' => true,
            ]);

            $this->actingAs($user)
                ->get(route('admin.users'))
                ->assertForbidden();
        }
    }

    public function test_deactivated_user_is_blocked_by_role_middleware(): void
    {
        $user = User::create([
            'name' => 'Pengurus Nonaktif',
            'username' => 'nonaktif',
            'password' => Hash::make('password123'),
            'role' => 'pengurus',
            'is_active' => false,
        ]);

        $this->actingAs($user)
            ->get(route('aspirasi.index'))
            ->assertRedirect(route('login'));
    }

    public function test_pengurus_cannot_edit_after_pembina_approval(): void
    {
        $pengurus = User::create([
            'name' => 'Pengurus',
            'username' => 'pengurus',
            'password' => Hash::make('password123'),
            'role' => 'pengurus',
            'is_active' => true,
        ]);
        $aspirasi = Aspirasi::create([
            'tracking_hash' => hash('sha256', 'DPS-26-WORKFLOW'),
            'kelas' => 'XII C',
            'kategori' => 'Fasilitas',
            'isi' => 'Contoh alur aspirasi.',
            'status' => 'Diproses',
            'approved_at' => now(),
            'submitted_at' => now(),
        ]);

        $this->actingAs($pengurus)
            ->patch(route('aspirasi.update', $aspirasi), [
                'status' => 'Diterima',
                'rekap' => 'Tidak boleh diubah',
            ])
            ->assertForbidden();
    }
}
