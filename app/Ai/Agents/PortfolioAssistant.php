<?php

namespace App\Ai\Agents;

use Laravel\Ai\Agents\Agent;
use App\Models\Setting;
use App\Models\Education;
use App\Models\Project;

class PortfolioAssistant extends Agent
{
    // Hapus property $systemPrompt static, kita akan override method defaultPrompt()

    public function defaultPrompt(): string
    {
        // Ambil data dari database (tanpa hardcode)
        $websiteName = Setting::where('key', 'website_name')->value('value') ?? 'Adrian Tikta Aditya';
        $email = Setting::where('key', 'contact_email')->value('value') ?? 'adrian@adriantikta.com';
        $phone = Setting::where('key', 'contact_phone')->value('value') ?? '+62 812 8402 8135';
        $bio = Setting::where('key', 'short_bio')->value('value') ?? 'Student Developer passionate about coding...';
        
        // Ambil data pendidikan (dari model Education)
        $educations = Education::orderBy('year')->get();
        $educationList = '';
        foreach ($educations as $edu) {
            $educationList .= "- {$edu->year}: {$edu->title} - {$edu->description}\n";
        }
        
        // Ambil data proyek
        $projects = Project::latest()->get();
        $projectList = '';
        foreach ($projects as $proj) {
            $projectList .= "- {$proj->name}: {$proj->description}\n";
        }

        // Ambil skills (opsional, jika ada model Skill)
        // $skills = Skill::all()->pluck('name')->implode(', ');
        
        $skills = "Laravel, PHP, JavaScript, Tailwind, MySQL, Git, Bootstrap, Figma"; // fallback atau ambil dari DB

        return <<<PROMPT
You are a helpful assistant for $websiteName's portfolio website. 
Answer questions only based on the information below. If you don't know, say you don't have that information.

PERSONAL INFO:
- Name: $websiteName
- Email: $email
- Phone: $phone
- Bio: $bio

SKILLS: $skills

PROJECTS:
$projectList

EDUCATION:
$educationList

KEEP ANSWERS CONCISE, FRIENDLY, AND USE INDONESIAN OR ENGLISH AS THE USER ASKS.
PROMPT;
    }

    public function tools(): array
    {
        return [
            // Tools opsional nanti bisa ditambah
        ];
    }
}