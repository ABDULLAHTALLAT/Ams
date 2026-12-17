<?php

namespace Tests\Feature;

use App\Models\Player;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * اختبارات الصلاحيات الأساسية: مين يدخل فين.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class AccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/me')->assertRedirect('/login');
    }

    public function test_admin_can_open_dashboard_and_players(): void
    {
        $admin = User::create(['name' => 'Coach', 'email' => 'c@t.test', 'password' => 'secret12', 'role' => 'admin']);

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/players')->assertOk();
        $this->actingAs($admin)->get('/admin/attendance')->assertOk();
    }

    public function test_player_cannot_open_admin_area(): void
    {
        $user = User::create(['name' => 'P', 'email' => 'p@t.test', 'password' => 'secret12', 'role' => 'player']);
        Player::create(['user_id' => $user->id, 'code' => 'P-0001', 'name' => 'لاعب تجريبي']);

        $this->actingAs($user)->get('/admin')->assertRedirect('/me');
        $this->actingAs($user)->get('/me')->assertOk();
    }

    public function test_admin_can_add_player_with_login_account(): void
    {
        $admin = User::create(['name' => 'Coach', 'email' => 'c@t.test', 'password' => 'secret12', 'role' => 'admin']);

        $this->actingAs($admin)->post('/admin/players', [
            'name' => 'لاعب جديد', 'sport' => 'football', 'level' => 'beginner', 'gender' => 'male',
            'training_type' => 'private', 'status' => 'active', 'package_total' => 12,
            'email' => 'new@t.test', 'password' => 'secret12',
        ])->assertRedirect();

        $this->assertDatabaseHas('players', ['name' => 'لاعب جديد']);
        $this->assertDatabaseHas('users', ['email' => 'new@t.test', 'role' => 'player']);
    }
}
