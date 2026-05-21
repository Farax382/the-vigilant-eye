<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\AIController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\CameraController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Google Authentication
|--------------------------------------------------------------------------
*/

Route::get('/auth/google', [SocialController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback', [SocialController::class, 'handleGoogleCallback']);

/*
|--------------------------------------------------------------------------
| AI Recognition
|--------------------------------------------------------------------------
*/

Route::post('/recognize', [AIController::class, 'recognize'])->name('recognize');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /* Dashboard */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /* Camera Monitoring */
    Route::delete('/cameras/{id}', [CameraController::class, 'destroy'])->name('camera.delete');
    Route::get('/cameras', [CameraController::class, 'index']);
    Route::post('/cameras/add', [CameraController::class, 'store'])->name('camera.add');
    Route::get('/cameras', [CameraController::class, 'index'])->name('cameras');
    Route::resource('cameras', CameraController::class);

    /* Video Investigation */
    Route::post('/temporary-person', [VideoController::class, 'temporaryPerson'])->name('temporary.person');
    Route::get('/heatmap', [VideoController::class, 'heatmap'])->name('heatmap');
    Route::get('/video-investigation', [VideoController::class, 'investigation'])->name('video.investigation');
    Route::post('/video-upload', [VideoController::class, 'upload'])->name('video.upload');
    Route::post('/start-detection', [VideoController::class, 'detect'])->name('video.detect');
    Route::post('/investigation-reset', [VideoController::class, 'reset'])->name('investigation.reset');

    /* Person Database */
    Route::get('/persons', [PersonController::class, 'index'])->name('persons.index');
    Route::get('/persons/create', [PersonController::class, 'create'])->name('persons.create');
    Route::post('/persons', [PersonController::class, 'store'])->name('persons.store');
    Route::get('/persons/{person}/edit', [PersonController::class, 'edit'])->name('persons.edit');
    Route::put('/persons/{person}', [PersonController::class, 'update'])->name('persons.update');
    Route::delete('/persons/{person}', [PersonController::class, 'destroy'])->name('persons.destroy');

    /* Profile */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';