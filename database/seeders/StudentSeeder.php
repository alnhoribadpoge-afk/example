<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'phone' => '+1-234-567-8900',
                'date_of_birth' => '2005-03-15',
                'address' => '123 Main St, New York, NY 10001'
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'phone' => '+1-234-567-8901',
                'date_of_birth' => '2004-07-22',
                'address' => '456 Oak Ave, Los Angeles, CA 90001'
            ],
            [
                'name' => 'Michael Johnson',
                'email' => 'michael@example.com',
                'phone' => '+1-234-567-8902',
                'date_of_birth' => '2005-11-10',
                'address' => '789 Pine Rd, Chicago, IL 60601'
            ],
            [
                'name' => 'Sarah Williams',
                'email' => 'sarah@example.com',
                'phone' => '+1-234-567-8903',
                'date_of_birth' => '2004-05-18',
                'address' => '321 Elm St, Houston, TX 77002'
            ],
            [
                'name' => 'David Brown',
                'email' => 'david@example.com',
                'phone' => '+1-234-567-8904',
                'date_of_birth' => '2005-09-25',
                'address' => '654 Maple Dr, Phoenix, AZ 85001'
            ],
        ];

        foreach ($students as $student) {
            Student::create($student);
        }
    }
}
