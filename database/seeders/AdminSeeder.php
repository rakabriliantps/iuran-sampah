<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'admin@sipas.local',
            ],
            [
                'name' => 'Administrator',
                'password' => Hash::make('SipasAdmin#2026!'),
                'role' => 'admin',
            ]
        );
    }
}