<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SkillController;
use Illuminate\Support\Facades\Route;

// ─── Public Routes ────────────────────────────────────────────────────────────

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('/skills', [SkillController::class, 'index'])->name('skills');
Route::get('/services', [ServiceController::class, 'index'])->name('services');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::post('/newsletter/subscribe', [HomeController::class, 'subscribeNewsletter'])
    ->name('newsletter.subscribe');

// ─── Auth Routes (Breeze) ─────────────────────────────────────────────────────
if (file_exists(__DIR__ . '/auth.php')) {
    require __DIR__ . '/auth.php';
}

// ─── Admin Routes ─────────────────────────────────────────────────────────────
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'verified', 'admin'])
    ->group(function () {

        // Dashboard
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Projects
        Route::resource('projects', Admin\ProjectController::class);
        Route::patch('projects/{project}/toggle-featured',  [Admin\ProjectController::class, 'toggleFeatured'])->name('projects.toggle-featured');
        Route::patch('projects/{project}/toggle-published', [Admin\ProjectController::class, 'togglePublished'])->name('projects.toggle-published');
        Route::delete('projects/{project}/images/{image}',  [Admin\ProjectController::class, 'deleteImage'])->name('projects.delete-image');

        // Skills
        Route::resource('skills', Admin\SkillController::class)->except(['show']);

        // Services
        Route::resource('services', Admin\ServiceController::class)->except(['show']);

        // Testimonials
        Route::resource('testimonials', Admin\TestimonialController::class)->except(['show']);

        // Messages
        Route::get('messages',                          [Admin\MessageController::class, 'index'])->name('messages.index');
        Route::get('messages/{message}',                [Admin\MessageController::class, 'show'])->name('messages.show');
        Route::patch('messages/{message}/status',       [Admin\MessageController::class, 'updateStatus'])->name('messages.status');
        Route::patch('messages/{message}/note',         [Admin\MessageController::class, 'addNote'])->name('messages.note');
        Route::delete('messages/{message}',             [Admin\MessageController::class, 'destroy'])->name('messages.destroy');
        Route::post('messages/bulk-action',             [Admin\MessageController::class, 'bulkAction'])->name('messages.bulk-action');

        // Blog
        Route::resource('blog', Admin\BlogController::class)->except(['show']);
        Route::patch('blog/{blog}/toggle-published', [Admin\BlogController::class, 'togglePublished'])->name('blog.toggle-published');

        // Profile
        Route::get('profile',           [Admin\ProfileController::class, 'index'])->name('profile.index');
        Route::put('profile',           [Admin\ProfileController::class, 'update'])->name('profile.update');
        Route::put('profile/password',  [Admin\ProfileController::class, 'updatePassword'])->name('profile.password');

        // Settings
        Route::get('settings',          [Admin\SettingController::class, 'index'])->name('settings.index');
        Route::put('settings',          [Admin\SettingController::class, 'update'])->name('settings.update');
    });