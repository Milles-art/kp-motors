<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\StoryController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\ProjectsController;
use App\Http\Controllers\Site\StoryController as PublicStoryController;
use App\Http\Controllers\Site\TestDriveController;
use App\Http\Controllers\Site\VehiclePageController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('public.home');

Route::get('/vehicles', [VehiclePageController::class, 'index'])->name('public.vehicles.index');
Route::get('/vehicles/{vehicle:slug}', [VehiclePageController::class, 'show'])->name('public.vehicles.show');

Route::get('/story', PublicStoryController::class)->name('public.story');
Route::get('/projects', ProjectsController::class)->name('public.projects');

Route::get('/contact', [ContactController::class, 'show'])->name('public.contact');

Route::get('/test-drive', [TestDriveController::class, 'create'])->name('public.testDrive');
Route::post('/test-drive', [TestDriveController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('public.testDrive.store');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('login', [AuthController::class, 'create'])->name('login');
    Route::post('login', [AuthController::class, 'store'])->middleware('throttle:login')->name('login.store');
    Route::post('logout', [AuthController::class, 'destroy'])->name('logout');

    Route::middleware(EnsureAdmin::class)->group(function (): void {
        Route::get('/', [LeadController::class, 'index'])->name('leads.index');
        Route::get('leads/{lead}', [LeadController::class, 'show'])->name('leads.show');
        Route::patch('leads/{lead}/status', [LeadController::class, 'updateStatus'])->name('leads.status');
        Route::post('leads/{lead}/notes', [LeadController::class, 'storeNote'])->name('leads.notes.store');

        Route::get('stories', [StoryController::class, 'index'])->name('stories.index');
        Route::post('stories', [StoryController::class, 'store'])->name('stories.store');
        Route::put('stories/{story}', [StoryController::class, 'update'])->name('stories.update');
        Route::patch('stories/{story}/publish', [StoryController::class, 'setPublished'])->name('stories.publish');
        Route::patch('stories/{story}/move', [StoryController::class, 'move'])->name('stories.move');
        Route::delete('stories/{story}', [StoryController::class, 'destroy'])->name('stories.destroy');

        Route::get('vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
        Route::get('vehicles/create', [VehicleController::class, 'create'])->name('vehicles.create');
        Route::post('vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
        Route::get('vehicles/{vehicle}/edit', [VehicleController::class, 'edit'])->name('vehicles.edit');
        Route::put('vehicles/{vehicle}', [VehicleController::class, 'update'])->name('vehicles.update');
        Route::delete('vehicles/{vehicle}', [VehicleController::class, 'destroy'])->name('vehicles.destroy');
    });
});

if (app()->isLocal() && config('kp_local_sso.directory')) {
    $registerLocalSso = require dirname(base_path(), 1).'/KP Control/local-sso/laravel.php';
    $registerLocalSso('kp-motors', 5181, '/admin/kp-control');
}
