<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use App\Models\Business;
use App\Models\Craftsman;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AlAlaminJewellersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $alamin_jewellers = User::create([
        //     'business_name' => 'NEW AL-AMIN JEWELLERS',
        //     'business_location' => 'New Market',
        //     'username' => 'alamin',
        //     'email' => 'alamin@gmail.com',
        //     'password' => Hash::make('alamin'),
        //     'password_text' => 'alamin'
        // ]);

        // AppSetting::create([
        //     'user_id' => $alamin_jewellers->id
        // ]);

        // $alamin_jewellers->assignRole('admin');
    }
}
