<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Employee;
use App\Models\Position;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('employees')->insert([
            [
                'firstname' => 'Hanif',
                'lastname' => 'Awaluddin',
                'email'=> 'hanifawaluddin12@gmail.com',
                'age' => 20,
                'position_id' => 1
            ],
            [
                'firstname' => 'Muhammad',
                'lastname' => 'Hanif',
                'email'=> 'hanifawaluddin22@gmail.com',
                 'age' => 25,
                'position_id' => 2
            ],
            [
                'firstname' => 'Muhammad',
                'lastname' => 'Awaluddin',
                'email'=> 'hanifawaluddin32@gmail.com',
                'age' => 23,
                'position_id' => 3
            ],
        ]);

        // FACTORY
        Employee::factory()
            ->count(200)
            ->recycle(Position::all())
            ->create();

    }
}

