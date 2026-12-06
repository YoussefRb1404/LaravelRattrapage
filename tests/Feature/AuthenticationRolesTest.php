<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\ProductPassport;
use App\Models\User;
use App\Notifications\CustomVerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthenticationRolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_consumer_can_register_without_forced_admin_role(): void
    {
        Notification::fake();

        $response = $this->post('/register', [
            'name' => 'Nouvelle Consommatrice',
            'email' => 'nouvelle@traceverte.fr',
            'password' => 'Password-2026!',
            'password_confirmation' => 'Password-2026!',
            'role' => 'consommateur',
        ]);

        $user = User::where('email', 'nouvelle@traceverte.fr')->firstOrFail();

        $response->assertRedirect('/dashboard');
        $this->assertTrue($user->isConsommateur());
        $this->assertSame(true, $user->is_approved);
    }

    public function test_register_rejects_admin_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Utilisateur Malveillant',
            'email' => 'malveillant@traceverte.fr',
            'password' => 'Password-2026!',
            'password_confirmation' => 'Password-2026!',
            'role' => 'admin',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertDatabaseMissing('users', ['email' => 'malveillant@traceverte.fr']);
    }

    public function test_a_producer_is_pending_until_approved(): void
    {
        $response = $this->post('/register', [
            'name' => 'Productrice Locale',
            'email' => 'productrice@traceverte.fr',
            'password' => 'Password-2026!',
            'password_confirmation' => 'Password-2026!',
            'role' => 'producteur',
            'organization' => 'Ferme des Alpes',
            'location' => 'Isère',
        ]);

        $user = User::where('email', 'productrice@traceverte.fr')->firstOrFail();

        $response->assertRedirect('/producteur/dashboard');
        $this->assertTrue($user->isProducteur());
        $this->assertFalse($user->is_approved);
    }

    public function test_login_redirects_by_role(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'admin@test.fr']);
        $producer = User::factory()->producteur()->create(['email' => 'producteur@test.fr']);
        $consumer = User::factory()->consommateur()->create(['email' => 'consommateur@test.fr']);

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])->assertRedirect('/admin/dashboard');
        Auth::logout();

        $this->post('/login', ['email' => $producer->email, 'password' => 'password'])->assertRedirect('/producteur/dashboard');
        Auth::logout();

        $this->post('/login', ['email' => $consumer->email, 'password' => 'password'])->assertRedirect('/dashboard');
    }

    public function test_a_consumer_cannot_access_the_admin_dashboard(): void
    {
        $consumer = User::factory()->consommateur()->create();

        $this->actingAs($consumer)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_a_pending_producer_cannot_delete_a_product(): void
    {
        $producer = User::factory()->producteur(false)->create();
        $product = ProductPassport::query()->create([
            'user_id' => $producer->id,
            'slug' => 'tomates-locales-test',
            'code' => 'TV-TEST-001',
            'name' => 'Tomates locales',
            'category' => 'Fruits & Légumes',
            'producer' => 'Ferme test',
            'region' => 'Drôme',
            'distance_km' => 42,
            'carbon_kg' => 0.42,
            'agrement' => 'FR-BIO-01',
            'certifications' => ['Bio', 'Local'],
            'parcel_coords' => '44.8, 5.0',
            'harvest_date' => 'Aujourd’hui',
            'vague_claim_contrast' => 'Test',
            'carbon_breakdown' => [],
            'journey' => [],
        ]);

        $this->actingAs($producer)
            ->delete(route('producer.products.destroy', $product))
            ->assertForbidden();
    }

    public function test_an_admin_can_approve_a_producer(): void
    {
        $admin = User::factory()->admin()->create();
        $producer = User::factory()->producteur(false)->create();

        $this->actingAs($admin)
            ->patch(route('admin.users.approve', $producer))
            ->assertRedirect();

        $this->assertTrue($producer->fresh()->is_approved);
    }

    public function test_logout_ends_the_session(): void
    {
        $consumer = User::factory()->consommateur()->create();

        $this->actingAs($consumer)
            ->post('/logout')
            ->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_email_verification_notification_can_be_sent(): void
    {
        Notification::fake();
        $consumer = User::factory()->consommateur()->unverified()->create();

        $consumer->sendEmailVerificationNotification();

        Notification::assertSentTo($consumer, CustomVerifyEmail::class);
    }

    public function test_two_factor_can_be_enabled(): void
    {
        $consumer = User::factory()->consommateur()->create();

        $this->actingAs($consumer);
        session(['auth.password_confirmed_at' => time()]);

        $this->post(route('two-factor.enable'))
            ->assertRedirect();

        $this->assertNotNull($consumer->fresh()->two_factor_secret);
        $this->assertNotNull($consumer->fresh()->two_factor_recovery_codes);
    }

    public function test_admin_cannot_remove_the_last_admin_role_from_self(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->patch(route('admin.users.role', $admin), ['role' => Role::Consommateur->value])
            ->assertSessionHasErrors('role');

        $this->assertTrue($admin->fresh()->isAdmin());
    }
}
