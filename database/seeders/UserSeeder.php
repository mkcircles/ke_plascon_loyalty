<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = [
            [
                'name' => 'Maurice Kamugisha',
                'email' => 'mkcircles@gmail.com',
                'password' => bcrypt('password'),
                'role' => 'admin'
            ],
            [
                'name' => 'Kayongo Daniel Adrian',
                'email' => 'daniel.kayongo@kansaiplascon.com',
                'password' => bcrypt('password'),
                'role' => 'admin'
            ],
        ];
        foreach ($users as $user) {
            \App\Models\User::create($user);
        }
    }
}
