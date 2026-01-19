<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or update the admin account
        Admin::updateOrCreate(
            ['email' => 'priyajob890@gmail.com'], // Change to your admin email
            [
                'name' => 'Priya Guru',           // Change to your admin name
                'password' => Hash::make('adminjobportal#890'), // Change to a strong password
            ]
        );

        echo "Admin account created successfully.\n";
    }
}
