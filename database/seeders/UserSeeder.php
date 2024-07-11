<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // DB::table('users')->insert([
        //     'name' => 'Abd Haris',
        //     'email' => 'haris.chamerlap@gmail.com',
        //     'password' => bcrypt('12345678'),
        // ]);

        $adminRole = Role::findByName('admin');
        $employeeRole = Role::findByName('employee');

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'),
        ]);

        $employee = User::create([
            'name' => 'Employee',
            'email' => 'employee@gmail.com',
            'password' => Hash::make('12345678'),
        ]);

        $admin->assignRole($adminRole);
        $employee->assignRole($employeeRole);
    }
}
