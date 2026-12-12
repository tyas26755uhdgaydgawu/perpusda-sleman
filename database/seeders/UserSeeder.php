<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

    $user = User::create([
    'name' => 'Putri',
    'email' => 'putri@gmail.com',
    'password' => 'password', 
    ]);

    $user->userProfile()->create([
    'bio' => "Contoh",
    'country' => "Indonesia",
    'birth_date' => "1995-08-15",
    ]);
    
    }
}
