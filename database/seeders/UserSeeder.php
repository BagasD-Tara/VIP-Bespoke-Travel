<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed akun pengguna VIP Bespoke Travel untuk pengujian JWT API Authentication.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Alexander Dubois',
                'email' => 'vip@bespoketravel.com',
                'password' => Hash::make('bespoke2026'),
            ],
            [
                'name' => 'Lucian Von Bern',
                'email' => 'concierge@bespoketravel.com',
                'password' => Hash::make('concierge2026'),
            ],
            [
                'name' => 'Dragon',
                'email' => 'dahlah@contoh.com',
                'password' => Hash::make('kucing123'),
            ],
        ];

        foreach ($users as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => $account['password'],
                ]
            );
        }
    }
}

