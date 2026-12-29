<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('Teste@2026'),
            'must_change_password' => false,
        ]);

        $response = $this->post(route('login.authenticate'), [
            'email' => $user->email,
            'password' => 'Teste@2026',
        ]);

        $response->assertRedirect(route('trips.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_must_change_password_on_first_access(): void
    {
        $user = User::factory()->create([
            'must_change_password' => true,
        ]);

        $this->actingAs($user)
            ->get(route('trips.index'))
            ->assertRedirect(route('password.change'));
    }

    public function test_admin_can_change_temporary_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('Teste@2026'),
            'must_change_password' => true,
        ]);

        $response = $this->actingAs($user)
            ->post(route('password.update'), [
                'password' => 'NovaSenha@2026',
                'password_confirmation' => 'NovaSenha@2026',
            ]);

        $response->assertRedirect(route('trips.index'));

        $user->refresh();

        $this->assertFalse($user->must_change_password);

        $this->assertTrue(
            Hash::check('NovaSenha@2026', $user->password)
        );
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $user = User::factory()->create([
            'must_change_password' => false,
        ]);

        $this->actingAs($user)
            ->delete(route('users.destroy', $user))
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
        ]);
    }
}
