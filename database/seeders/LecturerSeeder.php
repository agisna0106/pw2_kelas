<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
// FAKER
use Faker\Factory as Faker;

class LecturerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // inisiasi Faker
        $faker = Faker::create('ko_KR');

        $users = DB::table('users')->where('role', 0)->get();

        foreach($users as $user) {
            // nidn, address, user_id
            DB::table('lecturers')->insert([
                'nidn' => rand(1111111111, 9999999999),
                'address' => $faker->address,
                'user_id' => $user->id,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        

    }
}
