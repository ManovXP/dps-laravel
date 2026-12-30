<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class DatabaseBackupTest extends TestCase
{
    public function test_database_backup_download_is_restricted_to_admins(): void
    {
        $this->post(route('admin.backup.download'))
            ->assertRedirect(route('login'));

        foreach (['pengurus', 'pembina'] as $role) {
            $user = new User([
                'name' => ucfirst($role),
                'username' => $role,
                'role' => $role,
                'is_active' => true,
            ]);

            $this->actingAs($user)
                ->post(route('admin.backup.download'))
                ->assertForbidden();
        }
    }

    public function test_backup_history_delete_is_restricted_to_admins(): void
    {
        $filename = 'dps-backup-protected.sql';

        $this->delete(route('admin.backup.destroy', $filename))
            ->assertRedirect(route('login'));

        foreach (['pengurus', 'pembina'] as $role) {
            $user = new User([
                'name' => ucfirst($role),
                'username' => $role,
                'role' => $role,
                'is_active' => true,
            ]);

            $this->actingAs($user)
                ->delete(route('admin.backup.destroy', $filename))
                ->assertForbidden();
        }
    }
}
