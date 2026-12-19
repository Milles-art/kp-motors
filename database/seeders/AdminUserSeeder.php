<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = (string) env('ADMIN_EMAIL', 'admin@kpmotors.local');
        $password = (string) env('ADMIN_PASSWORD', 'kp-motors-admin-2026');

        $user = User::query()->firstOrNew(['email' => $email]);
        $user->forceFill([
            'name' => (string) env('ADMIN_NAME', 'KP Motors Admin'),
            'password' => $password,
            'is_admin' => true,
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        $this->command?->info("Admin user ready: {$email}");
    }
}
