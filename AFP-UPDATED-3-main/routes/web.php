<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\IncomingController;
use App\Http\Controllers\ReceivedController;
use App\Http\Controllers\OutgoingController;
use App\Http\Controllers\RejectedController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\TrackController;
use App\Http\Controllers\DocumentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard → Incoming
Route::get('/dashboard', function () {
    return redirect()->route('incoming.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// Authenticated pages
Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Document Pages
    |--------------------------------------------------------------------------
    */
    Route::get('/incoming', [IncomingController::class, 'index'])->name('incoming.index');
    Route::get('/received', [ReceivedController::class, 'index'])->name('received.index');
    Route::get('/outgoing', [OutgoingController::class, 'index'])->name('outgoing.index');
    Route::get('/rejected', [RejectedController::class, 'index'])->name('rejected.index');
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
    Route::get('/track', [TrackController::class, 'index'])->name('track.index');

 /*
|--------------------------------------------------
| Document Actions
|--------------------------------------------------
*/
Route::get('/documents/{document}/view', [DocumentController::class, 'view'])
    ->name('documents.view');

Route::get('/documents/{document}/download', [DocumentController::class, 'download'])
    ->name('documents.download');

Route::post('/documents/{document}/receive', [DocumentController::class, 'receive'])
    ->name('documents.receive');


Route::post('/documents', [DocumentController::class, 'store'])
    ->name('documents.store');


});

require __DIR__.'/auth.php';
