<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;



Route::get('/', [AdminController::class, 'home']);

Route::get('/home', [AdminController::class, 'index']);



Route::get('/create_room', [AdminController::class, 'create_room'])->name('create_room')->middleware(['auth','admin']);
Route::post('/add_room', [AdminController::class, 'add_room'])->name('add_room')->middleware(['auth','admin']);
Route::get('/view_room', [AdminController::class, 'view_room'])->name('view_room')->middleware(['auth','admin']);


Route::get('/room_delete/{id}', [AdminController::class, 'room_delete'])->name('room_delete')->middleware(['auth','admin']);
Route::get('/room_update/{id}', [AdminController::class, 'room_update'])->name('room_update')->middleware(['auth','admin']);


Route::post('/edit_room/{id}', [AdminController::class, 'edit_room'])->name('edit_room')->middleware(['auth','admin']);


Route::get('/room_details/{id}', [HomeController::class, 'room_details']);

Route::post('/add_booking/{id}', [HomeController::class, 'add_booking']);



////////////////bookings////////////******* */
Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings')->middleware(['auth','admin']);

Route::get('/delete_booking/{id}', [AdminController::class, 'delete_booking'])->name('delete_booking')->middleware(['auth','admin']);

Route::get('/approve_book/{id}', [AdminController::class, 'approve_book'])->name('approve_book')->middleware(['auth','admin']);

Route::get('/rejected_book/{id}', [AdminController::class, 'rejected_book'])->name('rejected_book')->middleware(['auth','admin']);

// ----------------------------
Route::get('/view_gallary', [AdminController::class, 'view_gallary'])->name('view_gallary')->middleware(['auth','admin']);

Route::post('/updload_gallary', [AdminController::class, 'updload_gallary'])->name('updload_gallary')->middleware(['auth','admin']);


Route::get('/delete_gallary/{id}', [AdminController::class, 'delete_gallary'])->name('delete_gallary')->middleware(['auth','admin']);


Route::post('/contact', [HomeController::class, 'contact'])->name('contact');


Route::get('/all_messages', [AdminController::class, 'all_messages'])->name('all_messages')->middleware(['auth','admin']);

Route::get('/send_mail/{id}', [AdminController::class, 'send_mail'])->name('send_mail')->middleware(['auth','admin']);

Route::post('/mail', [AdminController::class, 'mail'])->name('mail')->middleware(['auth','admin']);






Route::get('/our_rooms', [HomeController::class, 'our_rooms'])->name('our_rooms');

Route::get('/hotel_gallary', [HomeController::class, 'hotel_gallary'])->name('hotel_gallary');

Route::get('/contact_us', [HomeController::class, 'contact_us'])->name('contact_us');




// Route::get('/about', [HomeController::class, 'about'])->name('about');


































// use Illuminate\Support\Facades\Mail;

// Route::get('/send-test-mail', function () {
//     try {
//         Mail::raw('Test message from localhost.', function ($message) {
//             $message->to('youremail@gmail.com') // ← غيره إلى بريدك
//                     ->subject('Test Mail from Localhost');
//         });

//         return 'Test mail sent successfully!';
//     } catch (\Exception $e) {
//         return 'Error: ' . $e->getMessage();
//     }
// });





















// Route::middleware([
//     'auth:sanctum',
//     config('jetstream.auth_session'),
//     'verified',
// ])->group(function () {
//     Route::get('/dashboard', function () {
//         return view('dashboard');
//     })->name('dashboard');
// });
