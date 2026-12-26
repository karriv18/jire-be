<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('teams')->insert([
            [
                'name' => 'Development Team',
                'description' => 'Responsible for developing, maintaining, and improving the application.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Quality Assurance Team',
                'description' => 'Responsible for testing, identifying bugs, and ensuring application quality.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
