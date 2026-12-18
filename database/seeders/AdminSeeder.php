<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@seminarku.test'],
            [
                'name' => 'Administrator SeminarKu',
                'password' => 'Admin12345',
                'role' => 'admin',
            ]
        );
    }
}