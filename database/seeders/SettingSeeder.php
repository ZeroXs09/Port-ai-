<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Storage::disk('public')->makeDirectory('settings');

        Storage::disk('public')->put(
            'settings/logo-default.svg',
            $this->defaultLogoSvg()
        );

        Storage::disk('public')->put(
            'settings/favicon-default.ico',
            $this->defaultFaviconIco()
        );

        Storage::disk('public')->put(
            'settings/profile-default.jpg',
            $this->defaultProfileJpg()
        );

        $defaults = [
            'website_name' => 'Adrian Tikta Aditya',
            'logo_path' => '/storage/settings/logo-default.svg',
            'favicon_path' => '/storage/settings/favicon-default.ico',
            'primary_color' => '#22C55E',
            'website_description' => 'Student Developer portfolio showcasing projects, skills, and experience.',
            'profile_photo_path' => '/storage/settings/profile-default.jpg',
            'short_bio' => 'Student Developer passionate about coding, web development, and building modern digital experiences.',
        ];

        foreach ($defaults as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }

    private function defaultLogoSvg(): string
    {
        return <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 60" role="img" aria-label="Adrian.dev logo">
  <rect width="240" height="60" rx="16" fill="#ffffff"/>
  <rect x="8" y="8" width="44" height="44" rx="12" fill="#22C55E"/>
  <path d="M22 36V24h7.8c4.8 0 8 2.7 8 6.9s-3.2 6.9-8 6.9H22Zm5.8-3.8h1.8c2 0 3.2-1.1 3.2-3.1s-1.2-3.1-3.2-3.1h-1.8v6.2Z" fill="#ffffff"/>
  <text x="62" y="36" font-family="Arial, sans-serif" font-size="20" font-weight="700" fill="#0F172A">adrian.dev</text>
  <text x="154" y="36" font-family="Arial, sans-serif" font-size="20" font-weight="700" fill="#22C55E">_</text>
</svg>
SVG;
    }

    private function defaultFaviconIco(): string
    {
        $sizeImage = 16 * 16 * 4;
        $imageOffset = 22;
        $pixel = pack('C4', 34, 197, 94, 255);
        $imageData = str_repeat($pixel, 16 * 16);

        return pack('v3', 0, 1, 1)
            . pack('C4', 16, 16, 0, 0)
            . pack('v2', 1, 32)
            . pack('V2', $sizeImage, $imageOffset)
            . pack('V6', 40, 16, 32, 1, 32, 0)
            . pack('V4', $sizeImage, 0, 0, 0)
            . $imageData;
    }

    private function defaultProfileJpg(): string
    {
        $width = 400;
        $height = 400;
        $image = imagecreatetruecolor($width, $height);

        $background = imagecolorallocate($image, 248, 250, 252);
        $primary = imagecolorallocate($image, 34, 197, 94);
        $dark = imagecolorallocate($image, 15, 23, 42);
        $white = imagecolorallocate($image, 255, 255, 255);

        imagefilledrectangle($image, 0, 0, $width, $height, $background);
        imagefilledellipse($image, 200, 178, 170, 170, $white);

        imagefilledellipse($image, 150, 160, 66, 76, $dark);
        imagefilledellipse($image, 250, 160, 66, 76, $dark);
        imagefilledellipse($image, 200, 185, 58, 48, $dark);
        imagefilledellipse($image, 200, 210, 34, 20, $dark);

        imagefilledrectangle($image, 122, 285, 278, 355, $primary);
        imagefilledellipse($image, 200, 290, 130, 90, $primary);

        imagestring($image, 5, 112, 365, 'A.A', $dark);

        ob_start();
        imagejpeg($image, null, 92);
        $jpg = ob_get_clean();

        imagedestroy($image);

        return $jpg;
    }
}
