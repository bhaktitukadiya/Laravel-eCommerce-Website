<?php

use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', [HomeController::class, 'index'])->name('home');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
});

Route::middleware(['auth'])->prefix('admin')->group(function () {

        Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');

        // Role Management Routes
//        Route::resource('roles', RoleController::class);

        Route::get('/roles', [RoleController::class, 'index'])
        ->middleware('permission:role.view')
        ->name('admin.roles.index');

        Route::get('/roles/create', [RoleController::class, 'create'])
        ->middleware('permission:role.create')
        ->name('admin.roles.create');

        Route::post('/roles', [RoleController::class, 'store'])
        ->middleware('permission:role.create')
        ->name('admin.roles.store');

        Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])
        ->middleware('permission:role.edit')
        ->name('admin.roles.edit');

        Route::get('/roles/{role}/show', [RoleController::class, 'show'])
        ->middleware('permission:role.show')
        ->name('admin.roles.show');

        Route::put('/roles/{role}', [RoleController::class, 'update'])
        ->middleware('permission:role.edit')
        ->name('admin.roles.update');

        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
        ->middleware('permission:role.delete')
        ->name('admin.roles.destroy');

        Route::resource('permissions', PermissionController::class);
        Route::resource('users', UserController::class);

});

require __DIR__.'/auth.php';
