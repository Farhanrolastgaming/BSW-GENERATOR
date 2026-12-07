<?php

namespace Tests\Feature;

use App\Models\ActivationCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ActivationCodeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'user']);
    }

    public function test_admin_can_access_activation_codes_index(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.activation-codes.index'));

        $response->assertOk();
        $response->assertSee('Kode Aktivasi Tim Internal');
    }

    public function test_regular_user_cannot_access_admin_activation_codes(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.activation-codes.index'));

        $response->assertForbidden();
    }

    public function test_admin_can_create_custom_activation_code(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->post(route('admin.activation-codes.store'), [
            'custom_code' => 'GAP-TEST-2026',
            'note' => 'Farhan Test Staff',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('activation_codes', [
            'code' => 'GAP-TEST-2026',
            'note' => 'Farhan Test Staff',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_batch_generate_activation_codes(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->post(route('admin.activation-codes.store'), [
            'batch_count' => 5,
            'note' => 'Batch Penulis',
        ]);

        $response->assertRedirect();
        $this->assertEquals(5, ActivationCode::where('note', 'like', 'Batch Penulis%')->count());
    }

    public function test_admin_can_revoke_and_restore_activation_code(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $code = ActivationCode::create([
            'code' => 'GAP-KILL-0001',
            'note' => 'Karyawan Keluar',
            'is_active' => true,
        ]);

        // Revoke
        $response = $this->actingAs($admin)->post(route('admin.activation-codes.revoke', $code));
        $response->assertRedirect();
        $this->assertFalse($code->fresh()->is_active);
        $this->assertNotNull($code->fresh()->revoked_at);

        // Restore
        $response = $this->actingAs($admin)->post(route('admin.activation-codes.restore', $code));
        $response->assertRedirect();
        $this->assertTrue($code->fresh()->is_active);
        $this->assertNull($code->fresh()->revoked_at);
    }

    public function test_admin_can_delete_activation_code(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $code = ActivationCode::create([
            'code' => 'GAP-DEL-0001',
            'note' => 'Hapus Saya',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.activation-codes.destroy', $code));
        $response->assertRedirect();
        $this->assertDatabaseMissing('activation_codes', ['id' => $code->id]);
    }

    public function test_user_without_activation_is_redirected_to_activate_when_enforced(): void
    {
        config(['auth.test_activation_enforced' => true]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertRedirect(route('activation.form'));
    }

    public function test_user_with_active_activation_can_access_dashboard(): void
    {
        config(['auth.test_activation_enforced' => true]);

        $user = User::factory()->create();
        ActivationCode::create([
            'code' => 'GAP-VALID-01',
            'user_id' => $user->id,
            'is_active' => true,
            'activated_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
    }

    public function test_user_can_activate_account_with_valid_code(): void
    {
        config(['auth.test_activation_enforced' => true]);

        $user = User::factory()->create();
        $code = ActivationCode::create([
            'code' => 'GAP-CLAIM-01',
            'user_id' => null,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('activation.submit'), [
            'code' => 'gap-claim-01', // test case insensitivity
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertTrue($user->fresh()->hasActiveActivation());
        $this->assertEquals($user->id, $code->fresh()->user_id);
    }

    public function test_user_cannot_activate_with_invalid_or_revoked_code(): void
    {
        config(['auth.test_activation_enforced' => true]);

        $user = User::factory()->create();

        // 1. Invalid code
        $response = $this->actingAs($user)->post(route('activation.submit'), [
            'code' => 'INVALID-CODE',
        ]);
        $response->assertSessionHasErrors('code');

        // 2. Revoked code
        $revokedCode = ActivationCode::create([
            'code' => 'GAP-REVOKED-01',
            'user_id' => null,
            'is_active' => false,
        ]);

        $response = $this->actingAs($user)->post(route('activation.submit'), [
            'code' => 'GAP-REVOKED-01',
        ]);
        $response->assertSessionHasErrors('code');

        // 3. Already claimed by another user
        $otherUser = User::factory()->create();
        $claimedCode = ActivationCode::create([
            'code' => 'GAP-CLAIMED-01',
            'user_id' => $otherUser->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('activation.submit'), [
            'code' => 'GAP-CLAIMED-01',
        ]);
        $response->assertSessionHasErrors('code');
    }

    public function test_revoked_user_is_redirected_to_activate_and_sees_revoked_warning(): void
    {
        config(['auth.test_activation_enforced' => true]);

        $user = User::factory()->create();
        $code = ActivationCode::create([
            'code' => 'GAP-EX-STAFF',
            'user_id' => $user->id,
            'is_active' => false,
            'revoked_at' => now(),
        ]);

        // Attempting to access dashboard
        $response = $this->actingAs($user)->get(route('dashboard'));
        $response->assertRedirect(route('activation.form'));

        // Visiting activation page
        $activationPageResponse = $this->actingAs($user)->get(route('activation.form'));
        $activationPageResponse->assertOk();
        $activationPageResponse->assertSee('Akses Internal Dinonaktifkan');
    }

    public function test_super_admin_bypasses_activation_requirement(): void
    {
        config(['auth.test_activation_enforced' => true]);

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        // Admin has no activation code
        $this->assertNull($admin->activationCode);

        // Can still access dashboard
        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertOk();
    }

    public function test_admin_can_create_activation_code_with_manual_expired_date(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $targetDate = now()->addDays(30)->format('Y-m-d');

        $response = $this->actingAs($admin)->post(route('admin.activation-codes.store'), [
            'custom_code' => 'GAP-EXP-2026',
            'note' => 'Kontrak 30 Hari',
            'expires_at' => $targetDate,
        ]);

        $response->assertRedirect();

        $code = ActivationCode::where('code', 'GAP-EXP-2026')->first();
        $this->assertNotNull($code);
        $this->assertNotNull($code->expires_at);
        $this->assertEquals($targetDate . ' 23:59:59', $code->expires_at->format('Y-m-d H:i:s'));
        $this->assertFalse($code->isExpired());
    }

    public function test_user_cannot_activate_with_expired_code(): void
    {
        config(['auth.test_activation_enforced' => true]);

        $user = User::factory()->create();
        ActivationCode::create([
            'code' => 'GAP-EXPIRED-01',
            'user_id' => null,
            'is_active' => true,
            'expires_at' => now()->subDay(),
        ]);

        $response = $this->actingAs($user)->post(route('activation.submit'), [
            'code' => 'GAP-EXPIRED-01',
        ]);

        $response->assertSessionHasErrors('code');
        $this->assertFalse($user->fresh()->hasActiveActivation());
    }

    public function test_expired_user_is_redirected_to_activate_and_sees_expired_warning(): void
    {
        config(['auth.test_activation_enforced' => true]);

        $user = User::factory()->create();
        ActivationCode::create([
            'code' => 'GAP-PAST-01',
            'user_id' => $user->id,
            'is_active' => true,
            'activated_at' => now()->subMonth(),
            'expires_at' => now()->subDay(),
        ]);

        $this->assertFalse($user->hasActiveActivation());

        $response = $this->actingAs($user)->get(route('dashboard'));
        $response->assertRedirect(route('activation.form'));

        $activationPageResponse = $this->actingAs($user)->get(route('activation.form'));
        $activationPageResponse->assertOk();
        $activationPageResponse->assertSee('Masa Berlaku Kode Aktivasi Habis');
    }
}
