<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdmin = User::create([
            'email' => 'superadmin@baznas.com',
            'name' => 'SuperAdmin',
            'password' => bcrypt('@12345'),
        ]);

        $superAdmin->assignRole('SuperAdmin');
    }
}
