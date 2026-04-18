<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $roles = DB::table('roles')->pluck('id', 'slug');

        $users = [
            [
                'username' => 'admin',
                'name' => 'Admin User',
                'email' => 'admin@eaglepoint.local',
                'password' => Hash::make('Admin1234!@'),
                'role_id' => $roles['admin'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'username' => 'planner',
                'name' => 'Planner User',
                'email' => 'planner@eaglepoint.local',
                'password' => Hash::make('Planner1234!@'),
                'role_id' => $roles['planner'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'username' => 'reviewer',
                'name' => 'Reviewer User',
                'email' => 'reviewer@eaglepoint.local',
                'password' => Hash::make('Reviewer1234!@'),
                'role_id' => $roles['reviewer'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'username' => 'field_agent',
                'name' => 'Field Agent User',
                'email' => 'agent@eaglepoint.local',
                'password' => Hash::make('Agent1234!@'),
                'role_id' => $roles['field_agent'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['username' => $user['username']],
                $user
            );
        }
    }
}
