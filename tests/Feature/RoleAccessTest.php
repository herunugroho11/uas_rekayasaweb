<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_peserta_tidak_bisa_membuka_dashboard_admin(): void
    {
        $user = User::create([
            'name' => 'Peserta Testing',
            'email' => 'peserta@seminarku.test',
            'password' => 'Peserta12345',
            'role' => 'peserta',
        ]);

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_admin_tidak_bisa_membuka_dashboard_peserta(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@seminarku.test')->first();

        $this->actingAs($admin)
            ->get('/peserta/dashboard')
            ->assertForbidden();
    }
}