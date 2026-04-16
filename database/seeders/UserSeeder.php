<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
           // Supprimer l'admin existant pour éviter les doublons
    //User::truncate();

     DB::table('users')->updateOrInsert(
            ['email' => 'admin@teasea.cm'],
            [
                'name'              => 'Mekontso olivier',
                'email'             => 'admin@teasea.cm',
                'password'          => Hash::make('Admin@1234'),
                'email_verified_at' => now(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]
        );
    }
}
