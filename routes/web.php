<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\SettingController;
use App\Models\Program;
use App\Models\Video;

// Home Page
Route::get('/', function () {

    $programs = Program::where('is_active', true)
        ->latest()
        ->get();

    $videos = Video::where('is_active', true)
        ->latest()
        ->get();

    return view('pages.home', compact('programs', 'videos'));

})->name('home');


Route::get('/programs/{program}', function (Program $program) {
    return view('pages.program-details', compact('program'));
})->name('programs.show');


// Admin Authentication
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login.submit');


// Admin Dashboard
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // Programs Management
    Route::get('/programs', [ProgramController::class, 'index'])
        ->name('programs.index');

    Route::get('/programs/create', [ProgramController::class, 'create'])
        ->name('programs.create');

    Route::post('/programs', [ProgramController::class, 'store'])
        ->name('programs.store');

    Route::get('/programs/{program}', [ProgramController::class, 'show'])
        ->name('programs.show');

    Route::get('/programs/{program}/edit', [ProgramController::class, 'edit'])
        ->name('programs.edit');

    Route::put('/programs/{program}', [ProgramController::class, 'update'])
        ->name('programs.update');

    Route::delete('/programs/{program}', [ProgramController::class, 'destroy'])
        ->name('programs.destroy');


    // Videos Management
    Route::resource('videos', VideoController::class);


    // Settings
Route::get('/settings', [SettingController::class, 'index'])
    ->name('settings');

    Route::post('/settings/password', [SettingController::class, 'updatePassword'])
    ->name('settings.password');


    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});