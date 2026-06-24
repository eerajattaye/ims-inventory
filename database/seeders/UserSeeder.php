<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\V1\Department;
use App\Models\V1\Location;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $itDept = Department::where('code', 'IT')->first();
        $netopsDept = Department::where('code', 'NETOPS')->first();
        $hq = Location::where('code', 'HQ-001')->first();

        $users = [
            [
                'name' => 'Admin User',
                'email' => 'admin@ims.com',
                'password' => Hash::make('password'),
                'type' => 'admin',
                'default_location_id' => $hq?->id,
            ],
            [
                'name' => 'IT Manager',
                'email' => 'it.manager@example.com',
                'password' => Hash::make('password'),
                'type' => 'manager',
            ],
            [
                'name' => 'Network Engineer',
                'email' => 'net.eng@example.com',
                'password' => Hash::make('password'),
                'type' => 'technician',
            ],
            [
                'name' => 'Procurement Officer',
                'email' => 'procurement@example.com',
                'password' => Hash::make('password'),
                'type' => 'manager',
            ],
            [
                'name' => 'Facilities Manager',
                'email' => 'facilities@example.com',
                'password' => Hash::make('password'),
                'type' => 'manager',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
