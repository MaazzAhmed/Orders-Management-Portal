<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationPageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SystemSettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


// Route::get('/', function () {
//     return view('welcome');
// });

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/freelancer/orders/{order}/accept', [DashboardController::class, 'acceptFreelancerOrder'])
        ->name('freelancer.orders.accept');

    Route::post('/freelancer/orders/{order}/reject', [DashboardController::class, 'rejectFreelancerOrder'])
        ->name('freelancer.orders.reject');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';


Route::middleware('auth')->group(function () {

    // Users list — Admin ya view_users permission wala
    Route::get('/users', [UserController::class, 'index'])->middleware('check.perm:view_users')->name('users.index');

    Route::get('user/create', [RegisteredUserController::class, 'create'])
        ->name('register')->middleware('check.perm:create_user');

    Route::post('user/create', [RegisteredUserController::class, 'store'])->middleware('check.perm:create_user')->name('users.store');;

    Route::get('/users/{user}/view', [UserController::class, 'show'])->middleware('check.perm:view_users')->name('users.show');

    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->middleware('check.perm:edit_user')->name('users.edit');

    Route::Put('/users/{user}', [UserController::class, 'update'])->name('users.update');

    Route::get('/users/{user}/permissions', [UserController::class, 'editPermissions'])->name('users.permissions.edit');

    Route::delete('/users/{user}', [UserController::class, 'destroy'])->middleware('check.perm:delete_user')->name('users.destroy');

    Route::post('/users/{user}/permissions', [UserController::class, 'updatePermissions'])
        ->name('users.permissions.update');

    // --------------------------- Orders routes ---------------------------------------
    Route::get('/orders/create', [OrderController::class, 'create'])->middleware('check.perm:create_order')->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->middleware('check.perm:create_order')->name('orders.store');
    Route::get('/orders', [OrderController::class, 'index'])->middleware('check.perm:view_order')->name('orders.index');

    Route::get('/orders/{order}', [OrderController::class, 'show'])->middleware('check.perm:view_order')->name('orders.show');

    Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])->middleware('check.perm:edit_order')->name('orders.edit');

    Route::put('/orders/{order}', [OrderController::class, 'update'])->middleware('check.perm:edit_order')->name('orders.update');

    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->middleware(['verified'])->name('orders.destroy');

    // Departments Add
    Route::post('/departments/store-ajax', [OrderController::class, 'storeDepartmentAjax'])
        ->name('departments.store.ajax');

    // Order Files routes
    Route::post('/orders/{order}/files', [OrderController::class, 'storeFile'])->middleware('check.perm:upload_order_files')->name('orders.files.store');

    Route::put('/orders/{order}/files/{file}', [OrderController::class, 'updateFile'])->middleware('check.perm:upload_order_files')->name('orders.files.update');

    Route::delete('/orders/{order}/files/{file}', [OrderController::class, 'destroyFile'])->middleware('check.perm:upload_order_files')->name('orders.files.destroy');


    // ORder Revisions routes
    Route::post('/orders/{order}/revisions', [OrderController::class, 'storeRevision'])
        ->middleware('check.perm:edit_order')
        ->name('orders.revisions.store');

    Route::put('/orders/{order}/revisions/{revision}', [OrderController::class, 'updateRevision'])
        ->middleware('check.perm:edit_order')
        ->name('orders.revisions.update');

    Route::delete('/orders/{order}/revisions/{revision}', [OrderController::class, 'destroyRevision'])
        ->middleware('check.perm:edit_order')
        ->name('orders.revisions.destroy');

    // ORder Tasks routes
    Route::post('/orders/{order}/tasks', [OrderController::class, 'storeTask'])
        ->middleware('check.perm:create_order_task')
        ->name('orders.tasks.store');

    Route::put('/orders/{order}/tasks/{task}', [OrderController::class, 'updateTask'])
        ->middleware('check.perm:edit_order_task')
        ->name('orders.tasks.update');

    Route::delete('/orders/{order}/tasks/{task}', [OrderController::class, 'destroyTask'])
        ->middleware('check.perm:edit_order')
        ->name('orders.tasks.destroy');

    // Order QA routes
    Route::post('/orders/{order}/qas', [OrderController::class, 'storeQa'])
        // ->middleware('check.perm:create_order_qa')
        ->name('orders.qas.store');

    Route::delete('/orders/{order}/qas/{qa}', [OrderController::class, 'destroyQa'])
        // ->middleware('check.perm:create_order_qa')
        ->name('orders.qas.destroy');

    // ------Notifications------
    Route::get('/notifications', [NotificationPageController::class, 'system'])
        ->name('notifications.index');

    Route::get('/chat-notifications', [NotificationPageController::class, 'chat'])
        ->name('chat.notifications.index');

    // Calendar routes
    Route::get('/calendar', [CalendarController::class, 'index'])
        ->middleware('check.perm:view_order')
        ->name('calendar.index');

    Route::get('/calendar/events', [CalendarController::class, 'events'])
        ->middleware('check.perm:view_order')
        ->name('calendar.events');

    // Settings routes
    Route::get('/system-settings', [SystemSettingController::class, 'edit'])
    ->middleware('auth')
    ->name('system-settings.edit');

Route::post('/system-settings', [SystemSettingController::class, 'update'])
    ->middleware('auth')
    ->name('system-settings.update');
});
