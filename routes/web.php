
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;

Route::get('/', function () {
    return view('welcome');
});

// Enregistrer une réservation
Route::post('/reservation', [ReservationController::class, 'store'])
    ->name('reservations.store');

// Admin - Afficher les réservations
Route::get('/admin/reservations', [AdminReservationController::class, 'index'])
    ->name('admin.reservations.index');


// Admin - Supprimer une réservation
Route::delete('/admin/reservations/{id}', [AdminReservationController::class, 'destroy'])
    ->name('admin.reservations.destroy');
