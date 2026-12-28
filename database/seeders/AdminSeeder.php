<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Peran;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@siakad.test',
                'password' => 'password',
                'role' => Peran::ADMIN,
                'is_active' => true,
            ]
        );

        if ($admin->email_verified_at === null) {
            $admin->forceFill(['email_verified_at' => now()])->save();
        }
    }
}
