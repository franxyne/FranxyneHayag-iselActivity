<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run()
    {
        Student::insert([
            [
                'first_name' => 'Juan',
                'last_name' => 'Dela Cruz',
                'email' => 'juan@gmail.com',
                'age' => 20,
                'course' => 'BSIT',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'first_name' => 'Maria',
                'last_name' => 'Santos',
                'email' => 'maria@gmail.com',
                'age' => 21,
                'course' => 'BSCS',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'first_name' => 'Pedro',
                'last_name' => 'Reyes',
                'email' => 'pedro@gmail.com',
                'age' => 22,
                'course' => 'BSIT',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'first_name' => 'Ana',
                'last_name' => 'Lopez',
                'email' => 'ana@gmail.com',
                'age' => 19,
                'course' => 'BSBA',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'first_name' => 'Carlos',
                'last_name' => 'Garcia',
                'email' => 'carlos@gmail.com',
                'age' => 23,
                'course' => 'BSCS',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'first_name' => 'Liza',
                'last_name' => 'Mendoza',
                'email' => 'liza@gmail.com',
                'age' => 20,
                'course' => 'BSN',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'first_name' => 'Mark',
                'last_name' => 'Torres',
                'email' => 'mark@gmail.com',
                'age' => 21,
                'course' => 'BSIT',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'first_name' => 'Joy',
                'last_name' => 'Fernandez',
                'email' => 'joy@gmail.com',
                'age' => 22,
                'course' => 'BSED',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'first_name' => 'Ryan',
                'last_name' => 'Aquino',
                'email' => 'ryan@gmail.com',
                'age' => 24,
                'course' => 'BSIT',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'first_name' => 'Kim',
                'last_name' => 'Navarro',
                'email' => 'kim@gmail.com',
                'age' => 20,
                'course' => 'BSCS',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}