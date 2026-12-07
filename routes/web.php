<?php
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InterventionController;
use App\Http\Controllers\DashboardController;

// Accueil
Route::get('/', function () {
    return view('welcome');
});

// Authentification : visiteurs uniquement
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

// Déconnexion : utilisateurs connectés
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Interventions : utilisateurs connectés
Route::middleware('auth')->group(function () {
// Tableau de bord
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

    // Notifications
Route::get('/notifications', [NotificationController::class, 'index'])
    ->name('notifications.index');

Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
    ->name('notifications.read');

Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
    ->name('notifications.readAll');

    Route::get('/interventions', [InterventionController::class, 'index'])
        ->name('interventions.index');

    Route::get('/interventions/create', [InterventionController::class, 'create'])
        ->name('interventions.create');

    Route::post('/interventions', [InterventionController::class, 'store'])
        ->name('interventions.store');

    Route::get('/interventions/{intervention}/historique', [InterventionController::class, 'historique'])
    ->name('interventions.historique');

    Route::get('/interventions/{intervention}/edit', [InterventionController::class, 'edit'])
        ->name('interventions.edit');

    Route::put('/interventions/{intervention}', [InterventionController::class, 'update'])
        ->name('interventions.update');

    Route::delete('/interventions/{intervention}', [InterventionController::class, 'destroy'])
        ->name('interventions.destroy');
});
