<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\User;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApiIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_access_is_restricted_to_admin_accounts()
    {
        $villageUser = $this->makeVillageUser('desa-a@example.test', 'Desa A');
        $admin = User::create([
            'name' => 'Admin API',
            'email' => 'admin-api@example.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $this->getJson('/api/v1/applications')->assertUnauthorized();

        $this->postJson('/api/v1/auth/login', [
            'email' => $villageUser->email,
            'password' => 'password123',
        ])->assertForbidden();
        $this->assertDatabaseCount('personal_access_tokens', 0);

        $application = Application::create([
            'village_id' => $villageUser->village_id,
            'user_id' => $admin->id,
            'reference' => 'PL-API-ADMIN',
            'service' => 'Transfer domain',
            'reason' => 'Permintaan dicatat Admin.',
        ]);

        $token = $this->postJson('/api/v1/auth/login', [
            'email' => $admin->email,
            'password' => 'password123',
        ])->assertOk()->assertJsonPath('user.role', 'admin')->json('access_token');

        $this->withToken($token)->getJson('/api/v1/applications')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.reference', 'PL-API-ADMIN');
        $this->withToken($token)->postJson('/api/v1/applications', [
            'service' => 'Transfer domain',
            'reason' => 'Permintaan baru.',
        ])->assertStatus(405);
    }

    public function test_pending_accounts_cannot_obtain_api_tokens()
    {
        $village = Village::create([
            'name' => 'Menunggu',
            'district' => 'Banjarnegara',
            'status' => 'pending',
        ]);
        User::create([
            'name' => 'Pendaftar',
            'email' => 'pending@example.test',
            'password' => Hash::make('password123'),
            'role' => 'village',
            'status' => 'pending',
            'village_id' => $village->id,
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'pending@example.test',
            'password' => 'password123',
        ])->assertForbidden();
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_api_admin_can_manage_master_data_and_application_status()
    {
        $admin = User::create([
            'name' => 'Admin API',
            'email' => 'admin-api@example.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'approved',
        ]);
        $villageUser = $this->makeVillageUser();
        $application = Application::create([
            'village_id' => $villageUser->village_id,
            'user_id' => $admin->id,
            'reference' => 'PL-API-STATUS',
            'service' => 'DNS Baru',
            'reason' => 'Pengajuan untuk Admin API.',
        ]);

        $token = $this->postJson('/api/v1/auth/login', [
            'email' => $admin->email,
            'password' => 'password123',
        ])->assertOk()->json('access_token');

        $this->withToken($token)->getJson('/api/v1/admin/villages')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Sukamaju');

        $this->withToken($token)->postJson('/api/v1/admin/villages', [
            'name' => 'Desa API Baru',
            'district' => 'Batur',
            'dns' => 'desaapi.desa.id',
            'dns_expires_at' => '2027-12-31',
        ])->assertCreated()->assertJsonPath('data.status', 'approved');

        $this->withToken($token)->patchJson('/api/v1/admin/applications/'.$application->id, [
            'status' => 'Menunggu pembayaran',
        ])->assertUnprocessable();

        $domainApplication = Application::create([
            'village_id' => $villageUser->village_id,
            'user_id' => $admin->id,
            'reference' => 'PL-API-PAYMENT',
            'service' => 'Perpanjangan Domain',
            'reason' => 'Perpanjangan domain melalui API.',
        ]);

        $this->withToken($token)->patchJson('/api/v1/admin/applications/'.$domainApplication->id, [
            'status' => 'Menunggu pembayaran',
        ])->assertOk()->assertJsonPath('data.status', 'Menunggu pembayaran');

        $this->withToken($token)->patchJson('/api/v1/admin/applications/'.$application->id, [
            'status' => 'Selesai',
            'admin_note' => 'Selesai melalui API.',
        ])->assertOk()->assertJsonPath('data.status', 'Selesai');

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => 'Selesai',
            'admin_note' => 'Selesai melalui API.',
        ]);

        $this->withToken($token)->patchJson('/api/v1/admin/applications/'.$application->id, [
            'status' => 'Ditolak',
        ])->assertUnprocessable();

        $this->assertSame('Selesai', $application->fresh()->status);

        $tokenId = explode('|', $token, 2)[0];
        $this->withToken($token)->postJson('/api/v1/auth/logout')->assertOk();
        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $tokenId]);
    }

    private function makeVillageUser(string $email = 'desa@example.test', string $name = 'Sukamaju'): User
    {
        $village = Village::create([
            'name' => $name,
            'district' => 'Banjarnegara',
            'status' => 'approved',
        ]);

        return User::create([
            'name' => 'Pengguna Desa',
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => 'village',
            'status' => 'approved',
            'village_id' => $village->id,
        ]);
    }
}
