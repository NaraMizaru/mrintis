<?php

namespace Tests\Feature;

use App\Models\IdeaCheck;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Test fitur utama tahap desain Figma.
 *
 * RefreshDatabase membuat database test bersih untuk setiap test,
 * jadi data demo/development tidak ikut terhapus.
 */
class MrintisTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Landing page dan marketplace bisa dibuka tanpa login.
     */
    public function test_public_pages_can_be_opened(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Belanja Sekarang atau Bangun Bisnis Anda Sendiri');

        $this->get(route('marketplace', ['q' => 'kopi']))
            ->assertOk()
            ->assertSee('Kopi Arabika Sukabumi')
            ->assertDontSee('Brownies Panggang Cokelat');
    }

    /**
     * Pengguna dapat daftar dan langsung masuk dashboard.
     */
    public function test_user_can_register(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Amanda',
            'email' => 'amanda@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'amanda@example.com']);
    }

    /**
     * Pengguna yang sudah terdaftar dapat masuk dengan email dan password.
     */
    public function test_user_can_login(): void
    {
        $user = User::factory()->create([
            'email' => 'amanda@example.com',
            'password' => 'password123',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'amanda@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Pengguna login dapat menyimpan hasil cek ide.
     */
    public function test_user_can_check_business_idea(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('idea.store'), [
            'idea' => 'Jual camilan rumahan lewat pesanan online untuk mahasiswa Sukabumi',
            'capital_range' => '1_5_juta',
            'location' => 'Sukabumi',
            'skills' => 'Membuat kue dan menjual lewat WhatsApp',
        ]);

        $ideaCheck = IdeaCheck::firstOrFail();
        $response->assertRedirect(route('idea.show', $ideaCheck));
        $this->assertSame($user->id, $ideaCheck->user_id);
        $this->assertGreaterThanOrEqual(65, $ideaCheck->score);
    }

    /**
     * Pengguna tidak boleh membuka hasil cek ide milik orang lain.
     */
    public function test_user_cannot_view_another_users_idea_check(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ideaCheck = IdeaCheck::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($otherUser)
            ->get(route('idea.show', $ideaCheck))
            ->assertForbidden();
    }
}
