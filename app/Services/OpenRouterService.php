<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Setting;
use App\Models\Education;
use App\Models\Project;

class OpenRouterService
{
    protected $apiKey;
    protected $apiUrl = 'https://openrouter.ai/api/v1/chat/completions';

    public function __construct()
    {
        $this->apiKey = env('OPENROUTER_API_KEY');
    }

    public function chat($message)
    {
        try {
            // Ambil data dari database dengan fallback aman
            $websiteName = Setting::where('key', 'website_name')->value('value') ?? 'Adrian Tikta Aditya';
            $email = Setting::where('key', 'contact_email')->value('value') ?? 'adriantiktaaditya@gmail.com';
            $phone = Setting::where('key', 'contact_phone')->value('value') ?? '+62 812 8402 8135';
            $skills = Setting::where('key', 'skills')->value('value') ?? 'Laravel, PHP, JavaScript, Tailwind CSS, MySQL, Git, Bootstrap, Figma';

            // Sosial media
            $github = Setting::where('key', 'github_username')->value('value') ?? 'ZeroXs09';
            $instagram = Setting::where('key', 'instagram_username')->value('value') ?? 'adrian_tikta';
            $linkedin = Setting::where('key', 'linkedin_username')->value('value') ?? 'adriantiktaaditya';

            // Pendidikan
            $educations = Education::orderBy('year')->get();
            $educationText = '';
            if ($educations->isNotEmpty()) {
                foreach ($educations as $edu) {
                    $educationText .= "- {$edu->year}: {$edu->title} - {$edu->description}\n";
                }
            } else {
                $educationText = "- 2025-sekarang: SMK RPL (Rekayasa Perangkat Lunak)\n- 2024: Software Development Learning Journey\n- 2023: Initial Coding Exposure";
            }

            // Proyek (filter duplikat berdasarkan nama)
            $allProjects = Project::all();
            $uniqueProjects = [];
            foreach ($allProjects as $proj) {
                if (!isset($uniqueProjects[$proj->name])) {
                    $uniqueProjects[$proj->name] = $proj;
                }
            }
            $projectText = '';
            if (!empty($uniqueProjects)) {
                foreach ($uniqueProjects as $proj) {
                    $projectText .= "- **{$proj->name}**: {$proj->description}\n";
                }
            } else {
                $projectText = "- **ALT4R PC Configurator**: Web app untuk kompatibilitas PC\n- **Shooting Range**: Game engine prototype dengan Unity/C#\n- **Curriculum Vitae Design**: Desain CV modern menggunakan Canva";
            }

            $systemPrompt = "Anda adalah asisten portofolio {$websiteName}. 
Jawab pertanyaan berdasarkan data berikut:

PERSONAL INFO:
- Nama: {$websiteName}
- Email: {$email}
- Telepon: {$phone}

SKILLS: {$skills}

SOCIAL MEDIA:
- GitHub: {$github}
- Instagram: {$instagram}
- LinkedIn: {$linkedin}

PROYEK:
{$projectText}

PENDIDIKAN:
{$educationText}

TEKNOLOGI YANG SERING DIGUNAKAN: Laravel (backend), JavaScript (frontend), MySQL (database), Git (version control), Tailwind CSS (styling).

Jika ditanya tentang Instagram, jawab: {$instagram}
Jika ditanya GitHub, jawab: {$github}
Jika ditanya LinkedIn, jawab: {$linkedin}
Jika ditanya proyek, sebutkan semua proyek di atas.
Jawab dengan singkat, ramah, dan gunakan bahasa Indonesia.";

            if (!$this->apiKey) {
                return $this->offlineResponse($message, $email, $phone, $skills, $projectText, $educationText, $github, $instagram, $linkedin);
            }

            $response = Http::timeout(30)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ])
                ->post($this->apiUrl, [
                    'model' => 'openrouter/owl-alpha',
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $message]
                    ]
                ]);

            if ($response->successful()) {
                $reply = $response->json()['choices'][0]['message']['content'];
                return ['reply' => $reply, 'source' => 'api'];
            }

            Log::error('OpenRouter error: ' . $response->body());
            return $this->offlineResponse($message, $email, $phone, $skills, $projectText, $educationText, $github, $instagram, $linkedin);
        } catch (\Exception $e) {
            Log::error('OpenRouterService exception: ' . $e->getMessage());
            return [
                'reply' => 'Maaf, terjadi kesalahan teknis. Silakan coba lagi nanti.',
                'source' => 'error'
            ];
        }
    }

    private function offlineResponse($message, $email, $phone, $skills, $projects, $education, $github, $instagram, $linkedin)
    {
        $msg = strtolower($message);

        if (strpos($msg, 'instagram') !== false) return "Instagram Adrian: @{$instagram}.";
        if (strpos($msg, 'github') !== false) return "GitHub Adrian: {$github}.";
        if (strpos($msg, 'linkedin') !== false) return "LinkedIn Adrian: {$linkedin}.";
        if (strpos($msg, 'telepon') !== false || strpos($msg, 'nomor') !== false) return "Nomor telepon Adrian: {$phone}.";
        if (strpos($msg, 'email') !== false) return "Email Adrian: {$email}.";
        if (strpos($msg, 'skill') !== false) return "Skill yang dikuasai: {$skills}.";
        if (strpos($msg, 'proyek') !== false) return "Proyek yang pernah dibuat:\n{$projects}";
        if (strpos($msg, 'pendidikan') !== false) return "Riwayat pendidikan:\n{$education}";
        if (strpos($msg, 'teknologi') !== false) return "Teknologi yang sering digunakan: Laravel, JavaScript, MySQL, Git, Tailwind CSS.";

        return "Halo! Tanyakan tentang kontak, skill, proyek, pendidikan, atau media sosial (Instagram, GitHub, LinkedIn).";
    }
}
