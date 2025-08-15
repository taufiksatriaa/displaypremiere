<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DisplayController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Display Routes
Route::get('/', [DisplayController::class, 'index'])->name('display.index');
Route::get('/api/display', [DisplayController::class, 'api'])->name('display.api');
Route::get('/dual-slide', [DisplayController::class, 'dualSlide'])->name('display.dual-slide');
Route::get('/api/dual-slide', [DisplayController::class, 'dualSlideApi'])->name('display.dual-slide.api');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Admin routes (Protected with auth middleware)
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Doctor routes
    Route::get('/doctors', [AdminController::class, 'doctors'])->name('admin.doctors.index');
    Route::get('/doctors/create', [AdminController::class, 'createDoctor'])->name('admin.doctors.create');
    Route::post('/doctors', [AdminController::class, 'storeDoctor'])->name('admin.doctors.store');
    Route::get('/doctors/{doctor}', [AdminController::class, 'showDoctor'])->name('admin.doctors.show');
    Route::get('/doctors/{doctor}/edit', [AdminController::class, 'editDoctor'])->name('admin.doctors.edit');
    Route::put('/doctors/{doctor}', [AdminController::class, 'updateDoctor'])->name('admin.doctors.update');
    Route::delete('/doctors/{doctor}', [AdminController::class, 'deleteDoctor'])->name('admin.doctors.destroy');
    
    // Schedule routes
    Route::get('/schedules', [AdminController::class, 'schedules'])->name('admin.schedules.index');
    Route::get('/schedules/create', [AdminController::class, 'createSchedule'])->name('admin.schedules.create');
    Route::post('/schedules', [AdminController::class, 'storeSchedule'])->name('admin.schedules.store');
    Route::get('/schedules/{schedule}', [AdminController::class, 'showSchedule'])->name('admin.schedules.show');
    Route::get('/schedules/{schedule}/edit', [AdminController::class, 'editSchedule'])->name('admin.schedules.edit');
    Route::put('/schedules/{schedule}', [AdminController::class, 'updateSchedule'])->name('admin.schedules.update');
    Route::delete('/schedules/{schedule}', [AdminController::class, 'deleteSchedule'])->name('admin.schedules.destroy');
    
    // Room routes
    Route::get('/rooms', [AdminController::class, 'rooms'])->name('admin.rooms.index');
    Route::get('/rooms/create', [AdminController::class, 'createRoom'])->name('admin.rooms.create');
    Route::post('/rooms', [AdminController::class, 'storeRoom'])->name('admin.rooms.store');
    Route::get('/rooms/{room}', [AdminController::class, 'showRoom'])->name('admin.rooms.show');
    Route::get('/rooms/{room}/edit', [AdminController::class, 'editRoom'])->name('admin.rooms.edit');
    Route::put('/rooms/{room}', [AdminController::class, 'updateRoom'])->name('admin.rooms.update');
    Route::delete('/rooms/{room}', [AdminController::class, 'deleteRoom'])->name('admin.rooms.destroy');
    
    // Videos
    Route::get('/videos', [AdminController::class, 'videos'])->name('admin.videos.index');
    Route::get('/videos/create', [AdminController::class, 'createVideo'])->name('admin.videos.create');
    Route::post('/videos', [AdminController::class, 'storeVideo'])->name('admin.videos.store');
    Route::get('/videos/{video}', [AdminController::class, 'showVideo'])->name('admin.videos.show');
    Route::get('/videos/{video}/edit', [AdminController::class, 'editVideo'])->name('admin.videos.edit');
    Route::put('/videos/{video}', [AdminController::class, 'updateVideo'])->name('admin.videos.update');
    Route::delete('/videos/{video}', [AdminController::class, 'deleteVideo'])->name('admin.videos.destroy');
    
    // Excel Export/Import
    Route::get('/excel/import', [App\Http\Controllers\ExcelController::class, 'showImport'])->name('excel.import.form');
    Route::get('/excel/template', [App\Http\Controllers\ExcelController::class, 'exportTemplate'])->name('excel.template');
    Route::post('/excel/import', [App\Http\Controllers\ExcelController::class, 'import'])->name('excel.import');
});
