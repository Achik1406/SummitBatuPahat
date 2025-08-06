<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\RoomController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\MeetingEventController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;


Route::get('/', function () {
    return view('welcome');
})->name('welcome');
Route::view('/facilities', 'facilities')->name('facilities');
Route::view('/attraction', 'attraction')->name('attraction');
Route::view('/promotion', 'promotion')->name('promotion');
Route::view('/meeting-event', 'meeting-event')->name('events');

Route::view('/contact', 'contact')->name('contact');


Route::get('/accommodation', [RoomController::class, 'accommodation'])->name('accommodation');
Route::get('/gallery', [GalleryController::class, 'gallery'])->name('gallery');




Route::get('dashboard', function () {
    return auth()->check() 
        ? redirect()->route('admin.dashboard') 
        : redirect()->route('login');
});

Route::prefix('admin')->middleware('auth')->group(function () {
    
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('admin.logout');

    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');
    Route::get('/attractions', fn() => view('admin.attraction.attraction-management'))->name('admin.attractions');
    Route::get('/facilities', fn() => view('admin.facility-services.facility-management'))->name('admin.facilities');
    Route::get('/gallery', fn() => view('admin.gallery.gallery-management'))->name('admin.gallery');
    Route::get('/meetings', fn() => view('admin.meeting-event.meeting-event-management'))->name('admin.meetings');
    Route::get('/promotions', fn() => view('admin.promotion.promotion-management'))->name('admin.promotions');
    Route::get('/rooms', fn() => view('admin.room.room-management'))->name('admin.rooms');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::get('/rooms/create', function () {return view('admin.room.create-room');})->name('admin.rooms.create-room');
    Route::post('/rooms', [RoomController::class, 'store'])->name('admin.rooms.store');
    Route::get('/rooms/data', [RoomController::class, 'data'])->name('admin.rooms.data');
    Route::get('/rooms/{room}/edit', [RoomController::class, 'edit'])->name('admin.rooms.edit');
    Route::patch('/rooms/{room}', [RoomController::class, 'update'])->name('admin.rooms.update');
    Route::delete('/rooms/{room}', [RoomController::class, 'destroy'])->name('admin.rooms.destroy');

    Route::get('/meetings/create',function(){return view('admin.meeting-event.create-meeting');})->name('admin.meetings.create-meeting');
    Route::post('/meetings',[MeetingEventController::class,'store'])->name('admin.meetings.store');
    Route::get('/meetings/data',[MeetingEventController::class,'data'])->name('admin.meetings.data');
    Route::get('/meetings/{meeting}/edit',[MeetingEventController::class,'edit'])->name('admin.meetings.edit');
    Route::patch('/meetings/{meeting}',[MeetingEventController::class,'update'])->name('admin.meetings.update');
    Route::delete('/meetings/{meeting}',[MeetingEventController::class,'destroy'])->name('admin.meetings.destroy');

    Route::get('/gallery/create', fn() => view('admin.gallery.create-gallery'))->name('admin.gallery.create-gallery');
    Route::post('/gallery', [GalleryController::class, 'store'])->name('admin.gallery.store');
    Route::get('/gallery/data', [GalleryController::class, 'data'])->name('admin.gallery.data');
    Route::get('/gallery/{gallery}/edit', [GalleryController::class, 'edit'])->name('admin.gallery.edit');
    Route::patch('/gallery/{gallery}', [GalleryController::class, 'update'])->name('admin.gallery.update');
    Route::delete('/gallery/{gallery}', [GalleryController::class, 'destroy'])->name('admin.gallery.destroy');



    Route::post('/upload/image', [ImageController::class, 'apiUploadFile'])->name('admin.upload.image');

});

require __DIR__.'/auth.php';
