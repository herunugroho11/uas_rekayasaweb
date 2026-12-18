<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dapat_login_dan_diarahkan_ke_dashboard_admin(): void
    {
        $this->seed();

        $response = $this->post('/login', [
            'email' => 'admin@seminarku.test',
            'password' => 'Admin12345',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_peserta_dapat_login_dan_diarahkan_ke_dashboard_peserta(): void
    {
        $user = User::create([
            'name' => 'Peserta Testing',
            'email' => 'peserta.testing@seminarku.test',
            'password' => 'Peserta12345',
            'role' => 'peserta',
        ]);

        $response = $this->post('/login', [
            'email' => 'peserta.testing@seminarku.test',
            'password' => 'Peserta12345',
        ]);

        $response->assertRedirect(route('peserta.dashboard'));
        $this->assertAuthenticatedAs($user);
    }
}