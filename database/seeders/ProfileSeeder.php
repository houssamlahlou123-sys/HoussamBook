<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Profile::query()->updateOrCreate(
            ['email' => 'houssam.lahlou123@gmail.com'],
            [
                'name' => 'Houssam El hlou',
                'password' => bcrypt('Houssam@oussama@123'),
                'role' => 'admin',
            ],
        );
    }
}
