<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminSettingController extends Controller
{
    public function index()
    {
        return view('admin.settings');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'website_name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,png,svg,webp|max:2048',
            'favicon' => 'nullable|image|mimes:ico,png|max:1024',
            'primary_color' => 'required|regex:/^#[a-f0-9]{6}$/i',
            'website_description' => 'required|string|max:500',
            'profile_photo' => 'nullable|image|mimes:jpg,png,webp|max:2048',
            'short_bio' => 'required|string|max:500',
        ]);

        $settings = [
            'website_name' => $validated['website_name'],
            'primary_color' => $validated['primary_color'],
            'website_description' => $validated['website_description'],
            'short_bio' => $validated['short_bio'],
        ];

        $fileMappings = [
            'logo' => 'logo_path',
            'favicon' => 'favicon_path',
            'profile_photo' => 'profile_photo_path',
        ];

        foreach ($fileMappings as $inputName => $settingKey) {
            if ($request->hasFile($inputName)) {
                $previousPath = setting($settingKey);
                $settings[$settingKey] = $this->storeSettingFile($request, $inputName, $inputName);
                $this->deletePreviousSettingFile($previousPath);
            }
        }

        foreach ($settings as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()
            ->back()
            ->with('success', 'Settings updated successfully.');
    }

    private function storeSettingFile(Request $request, string $inputName, string $key): string
    {
        $file = $request->file($inputName);
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $filename = sprintf('%s_%d.%s', $key, time(), $extension);

        Storage::disk('public')->makeDirectory('settings');

        return '/storage/' . Storage::disk('public')->putFileAs('settings', $file, $filename);
    }

    private function deletePreviousSettingFile(?string $path): void
    {
        if (empty($path) || !str_starts_with($path, '/storage/settings/')) {
            return;
        }

        $relativePath = ltrim($path, '/');

        if (Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }
    }
}
