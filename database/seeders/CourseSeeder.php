<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run()
    {
        Course::create([
            'title' => 'Основы алгоритмизации и программирования',
            'description' => 'blah blah blah',
            'image' => '/uploads/images/alg.png',
            'price' => '1490',
        ]);

        Course::create([
            'title' => 'Основы проектирования баз данных',
            'description' => 'blah blah blah',
            'image' => '/uploads/images/db.png',
            'price' => '3249',
        ]);

        Course::create([
            'title' => 'Основы веб-дизайна',
            'description' => 'blah blah blah',
            'image' => '/uploads/images/web.png',
            'price' => '990',
        ]);
    }
}
