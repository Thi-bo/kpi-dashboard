<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@kpi-dashboard.com'],
            [
                'uuid'     => Str::uuid()->toString(),
                'name'     => 'Admin',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}
