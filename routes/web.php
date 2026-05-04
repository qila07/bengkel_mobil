<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CarouselController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\VehiclesController;
use App\Http\Controllers\BookingsController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\SparepartsController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\PaymentsController;
use App\Http\Controllers\ClientController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [ClientController::class, 'index'])->name('home');
Route::get('/clients/book', [ClientController::class, 'book'])
    ->middleware(['auth', 'role:customer'])
    ->name('clients.book');
Route::post('/clients/book', [ClientController::class, 'storeBooking'])
    ->name('clients.book.store')
    ->middleware('auth');

Route::get('/clients/vehicles', [ClientController::class, 'vehicles'])
    ->name('clients.vehicles')
    ->middleware(['auth']);

Route::get('/clients/payments', [ClientController::class, 'payments'])
    ->name('clients.payments')
    ->middleware(['auth']);

Route::get('/clients/status', [ClientController::class, 'status'])
    ->name('clients.status')
    ->middleware(['auth']);

Route::get('/client/transaction/{id}', [ClientController::class, 'transaction'])
    ->name('clients.transaction');

// Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
Route::get('/carousel', [CarouselController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('carousel.index');

Route::post('/carousel', [CarouselController::class, 'store'])->name('carousel.store');
Route::get('/carousel/create', [CarouselController::class, 'create'])->name('carousel.create');
Route::get('/carousel/{id}/edit', [CarouselController::class, 'edit'])->name('carousel.edit');
Route::put('/carousel/{id}', [CarouselController::class, 'update'])->name('carousel.update');
Route::delete('/carousel/{id}', [CarouselController::class, 'destroy'])->name('carousel.destroy');

Route::get('/vehicles', [VehiclesController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('vehicles.index');
Route::post('/vehicles', [VehiclesController::class, 'store'])->name('vehicles.store');
Route::put('/vehicles/{id}', [VehiclesController::class, 'update'])->name('vehicles.update');
Route::delete('/vehicles/{id}', [VehiclesController::class, 'destroy'])->name('vehicles.destroy');
Route::get('/vehicles/create', [VehiclesController::class, 'create'])->name('vehicles.create');
Route::get('/vehicles/{id}/edit', [VehiclesController::class, 'edit'])->name('vehicles.edit');
Route::get('/vehicles/create', [VehiclesController::class, 'create'])->name('vehicles.create');

Route::get('/bookings', [BookingsController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('bookings.index');
Route::get('/bookings/create', [BookingsController::class, 'create'])->name('bookings.create');
Route::get('/bookings/{id}/edit', [BookingsController::class, 'edit'])->name('bookings.edit');
Route::post('/bookings', [BookingsController::class, 'store'])->name('bookings.store');
Route::put('/bookings/{id}', [BookingsController::class, 'update'])->name('bookings.update');
Route::delete('/bookings/{id}', [BookingsController::class, 'destroy'])->name('bookings.destroy');

Route::get('/services', [ServicesController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('services.index');

Route::post('/services', [ServicesController::class, 'store'])->name('services.store');
Route::put('/services/{id}', [ServicesController::class, 'update'])->name('services.update');
Route::delete('/services/{id}', [ServicesController::class, 'destroy'])->name('services.destroy');
Route::get('/services/create', [ServicesController::class, 'create'])->name('services.create');
Route::get('/services/{id}/edit', [ServicesController::class, 'edit'])->name('services.edit');

Route::get('/spareparts', [SparepartsController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('spareparts.index');

Route::post('/spareparts', [SparepartsController::class, 'store'])->name('spareparts.store');
Route::put('/spareparts/{id}', [SparepartsController::class, 'update'])->name('spareparts.update');
Route::delete('/spareparts/{id}', [SparepartsController::class, 'destroy'])->name('spareparts.destroy');
Route::get('/spareparts/create', [SparepartsController::class, 'create'])->name('spareparts.create');
Route::get('/spareparts/{id}/edit', [SparepartsController::class, 'edit'])->name('spareparts.edit');

Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
Route::get('/payments', [PaymentsController::class, 'index'])->name('payments.index');
// Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');

Route::get('/admin', [AdminController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.index');

Route::get('/clients', [ClientController::class, 'index'])
    ->middleware(['auth', 'role:customer'])
    ->name('clients.index');

Route::get('/auth/login', [LoginController::class, 'index'])->name('auth.login');
Route::post('/auth/login', [LoginController::class, 'store'])->name('login.store');

Route::get('/auth/register', [RegisterController::class, 'index'])->name('auth.register');
Route::post('/auth/register', [RegisterController::class, 'store'])->name('register.store');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/auth/login'); 
})->name('logout');