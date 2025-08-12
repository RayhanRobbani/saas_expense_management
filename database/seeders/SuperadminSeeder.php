<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperadminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superadmin = User::create([
            'business_name' => 'FourBIT',
            'business_location' => 'New Market',
            'username' => 'superadmin',
            'email' => 'superadmin@fourbit.xyz',
            'password' => Hash::make('superadmin!@#$'),
        ]);

        AppSetting::create([
            'user_id' => $superadmin->id
        ]);

        $superadmin->assignRole('superadmin');

        $demo = User::create([
            'business_name' => 'FourBIT Demo',
            'business_location' => 'New Market',
            'username' => 'demo',
            'email' => 'demo@fourbit.xyz',
            'password' => Hash::make('demo'),
            'password_text' => 'demo'
        ]);

        AppSetting::create([
            'user_id' => $demo->id
        ]);

        $demo->assignRole('demo');
    }
}
