<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\AdminWhatsApp;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminWhatsAppTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        // Minimal schema for these tests, then apply the actual feature migration.
        Schema::create('users', function (Blueprint $table) {
            $table->string('id_user')->primary();
            $table->string('username');
            $table->string('password');
            $table->string('hak_akses');
            $table->string('status');
            $table->timestamps();
        });
        Schema::create('detail_staff', function (Blueprint $table) {
            $table->string('id_user')->primary();
            $table->string('no_hp')->nullable();
            $table->timestamps();
        });
        $migration = require database_path('migrations/2026_12_08_000001_add_no_whatsapp_to_detail_staff_table.php');
        $migration->up();
    }

    private function account(string $id, string $role = 'admin', string $status = 'active', ?string $wa = null): User
    {
        DB::table('users')->insert([
            'id_user' => $id, 'username' => $id, 'password' => 'not-used',
            'hak_akses' => $role, 'status' => $status,
        ]);
        DB::table('detail_staff')->insert([
            'id_user' => $id, 'no_hp' => '1234567890', 'no_whatsapp' => $wa,
        ]);

        return User::findOrFail($id);
    }

    public function test_admin_updates_only_own_whatsapp_and_preserves_telegram(): void
    {
        $admin = $this->account('admin1');
        $this->account('admin2', 'admin', 'active', '6281234567890');
        $this->actingAs($admin)->from('/dashboard/profile-users')
            ->post(route('profile-admin.whatsapp'), ['no_whatsapp' => '0812-3456-7891', 'id_user' => 'admin2'])
            ->assertRedirect('/dashboard/profile-users')->assertSessionHas('success');

        $this->assertDatabaseHas('detail_staff', [
            'id_user' => 'admin1', 'no_hp' => '1234567890', 'no_whatsapp' => '6281234567891',
        ]);
        $this->assertDatabaseHas('detail_staff', ['id_user' => 'admin2', 'no_whatsapp' => '6281234567890']);

        $this->post(route('profile-admin.whatsapp'), ['no_whatsapp' => 'abc'])
            ->assertSessionHasErrors('no_whatsapp');
        $this->assertDatabaseHas('detail_staff', ['id_user' => 'admin1', 'no_whatsapp' => '6281234567891']);

        $this->post(route('profile-admin.whatsapp'), ['no_whatsapp' => ''])->assertSessionHas('success');
        $this->assertDatabaseHas('detail_staff', ['id_user' => 'admin1', 'no_whatsapp' => null, 'no_hp' => '1234567890']);
    }

    public function test_non_admin_cannot_update_contact(): void
    {
        $kaprodi = $this->account('kaprodi1', 'kaprodi');
        $this->actingAs($kaprodi)->post(route('profile-admin.whatsapp'), ['no_whatsapp' => '081234567890'])
            ->assertForbidden();
    }

    public function test_public_login_shows_only_valid_active_admin_contacts(): void
    {
        $this->account('admin1', 'admin', 'active', '6281234567890');
        $this->account('admin2', 'admin', 'unactive', '6281234567891');
        $this->account('kaprodi1', 'kaprodi', 'active', '6281234567892');
        $this->account('admin3', 'admin', 'active', 'invalid');

        $links = AdminWhatsApp::publicLinks();
        $this->assertCount(1, $links);
        $this->assertStringStartsWith('https://wa.me/6281234567890?', $links[0]);
        $this->get('/')->assertOk()->assertSee('https://wa.me/6281234567890?')
            ->assertDontSee('6281234567891')->assertDontSee('6281234567892')->assertDontSee('1234567890?text=invalid');
    }
}
