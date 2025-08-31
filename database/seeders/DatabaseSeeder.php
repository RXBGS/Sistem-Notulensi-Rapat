<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::create([
        //     'name' => 'AdminWebsite',
        //     'email' => 'admin@website.com',
        //     'password' => Hash::make('admin')
        // ]);
        // User::create([
        //     'name' => 'AdminBPS',
        //     'email' => 'admin@bpsngawi.go.id',
        //     'password' => Hash::make('admin')
        // ]);
        // User::create([
        //     'name' => 'Johan Wahyu utomo',
        //     'email' => 'johan@bpsngawi.go.id',
        //     'password' => Hash::make('admin')
        // ]);
        User::create([
            'name' => 'Rizal Bagus',
            'email' => 'rizal@bpsngawi.go.id',
            'password' => Hash::make('admin')
        ]);
    }
}
