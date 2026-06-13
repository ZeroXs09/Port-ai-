<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run()
    {
        Project::create([
            'name' => 'ALT4R PC Configurator',
            'category' => 'WEB APPLICATION',
            'year' => '2026',
            'description' => 'A modular, e-commerce aligned PC component perakit tool. Validates specs matching compatibility rules based on a robust relational SQL schema backend.',
            'tech_stack' => 'Laravel, MySQL'
        ]);

        Project::create([
            'name' => 'Shooting Range',
            'category' => 'GAME ENGINE',
            'year' => '2025',
            'description' => 'Designing and coding core tactical gameplay physics and clean state transition matrices. Focused on clean script separation and efficient lifecycle handling.',
            'tech_stack' => 'Unity, C#'
        ]);

        Project::create([
            'name' => 'Curriculum Vitae',
            'category' => 'DESIGN',
            'year' => '2026',
            'description' => 'Designing a curriculum vitae using Canva with modern layout.',
            'tech_stack' => 'Canva'
        ]);
    }
}