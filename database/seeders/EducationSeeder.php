<?php

namespace Database\Seeders;

use App\Models\Education;
use Illuminate\Database\Seeder;

class EducationSeeder extends Seeder
{
    public function run(): void
    {
        $educations = [
            [
                'title' => 'SMK Student - Rekayasa Perangkat Lunak (RPL)',
                'year' => '2025 - CURRENT',
                'description' => 'Studying fundamental software logic patterns, structured design schemas, compiler languages, and web engineering. Focus on writing clean modular systems.',
            ],
            [
                'title' => 'Software Development Learning Journey',
                'year' => '2024',
                'description' => 'Self-driven integration studies, exploring responsive layout logic, OOP design scripts, framework integration (Laravel), version control workflows, and performance rules.',
            ],
            [
                'title' => 'Initial Coding Exposure',
                'year' => '2023',
                'description' => 'Started creating static layouts and basic algorithms. Discovered core excitement for programming.',
            ],
            [
                'title' => 'PMR Unit of SMPN 9 Tangerang',
                'year' => '2023 - 2024',
                'description' => 'Fully responsible for coordinating the committee, preparing the activity schedule, and ensuring the new member induction event runs successfully. This experience shaped my leadership character and coordination skills within a team.',
            ],
        ];

        foreach ($educations as $education) {
            Education::updateOrCreate(
                [
                    'title' => $education['title'],
                    'year' => $education['year'],
                ],
                [
                    'description' => $education['description'],
                ]
            );
        }
    }
}
