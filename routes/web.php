<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminSettingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\OpenRouterFallbackChatController;
use App\Http\Controllers\Admin\AdminProjectController;
use App\Http\Controllers\Admin\AdminEducationController;
use App\Models\Education;
use App\Models\Project;
use Illuminate\Support\Facades\Route;   


Route::get('/', function () {
    $projects = Project::latest()->get();
    $educations = Education::orderBy('year')->get();

    return view('home', compact(
        'projects',
        'educations'
    ));
})->name('home');

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings');
    Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
    Route::get('/messages', [AdminController::class, 'messages'])->name('messages');
    Route::delete('/messages/{message}', [AdminController::class, 'deleteMessage'])->name('messages.delete');

    // Projects CRUD
    Route::get('/projects', [AdminProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [AdminProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [AdminProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}/edit', [AdminProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{project}', [AdminProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [AdminProjectController::class, 'destroy'])->name('projects.destroy');

    // Education CRUD
    Route::get('/education', [AdminEducationController::class, 'index'])->name('education.index');
    Route::get('/education/create', [AdminEducationController::class, 'create'])->name('education.create');
    Route::post('/education', [AdminEducationController::class, 'store'])->name('education.store');
    Route::get('/education/{education}/edit', [AdminEducationController::class, 'edit'])->name('education.edit');
    Route::put('/education/{education}', [AdminEducationController::class, 'update'])->name('education.update');
    Route::delete('/education/{education}', [AdminEducationController::class, 'destroy'])->name('education.destroy');
});

Route::post('/chat/send', [ChatController::class, 'chat'])->name('chat.send');
Route::post('/chat/send/fallback', [OpenRouterFallbackChatController::class, 'chat'])->name('chat.send.fallback');

// Contact form submission
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
