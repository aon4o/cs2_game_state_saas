<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\CSToken;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->withoutTwoFactor()->create([
            'name' => 'Super Admin',
            'username' => 'admin',
            'email' => 'admin@cs.bg',
            'is_admin' => true,
            'password' => 'password',
        ]);

        $client = User::factory()->withoutTwoFactor()->create([
            'name' => 'Test User',
            'username' => 'test',
            'email' => 'test@cs.bg',
            'password' => 'password',
        ]);

        CSToken::factory()->create([
            'user_id' => $admin->id,
        ]);

        CSToken::factory()->create([
            'user_id' => $client->id,
        ]);
    }
}
