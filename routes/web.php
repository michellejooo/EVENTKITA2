<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\PublicEventController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [PublicEventController::class, 'home'])->name('home');
Route::get('/events', [PublicEventController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [PublicEventController::class, 'show'])->name('events.show');
Route::get('/', [PublicEventController::class, 'home'])->name('home');
Route::get('/events', [PublicEventController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [PublicEventController::class, 'show'])->name('events.show');
Route::view('/tentang', 'about')->name('about');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Student Routes
Route::prefix('student')->name('student.')->middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/my-events', [StudentController::class, 'myEvents'])->name('my-events');
    Route::post('/events/{event}/register', [StudentController::class, 'registerEvent'])->name('events.register');
    Route::match(['post', 'patch'], '/registrations/{registration}/cancel', [StudentController::class, 'cancelRegistration'])->name('registrations.cancel');
    Route::get('/registrations/{registration}/ticket', [StudentController::class, 'showTicket'])->name('registrations.ticket');
    Route::post('/notifications/read', [StudentController::class, 'markNotificationsRead'])->name('notifications.read');
    Route::get('/calendar', [StudentController::class, 'calendar'])->name('calendar');
    Route::get('/history', [StudentController::class, 'history'])->name('history');
    Route::get('/profile', [StudentController::class, 'profile'])->name('profile');
    Route::put('/profile', [StudentController::class, 'updateProfile'])->name('profile.update');
});

// Organizer Routes (Panitia)
Route::prefix('organizer')->name('organizer.')->middleware(['auth', 'role:panitia'])->group(function () {
    Route::get('/dashboard', [OrganizerController::class, 'dashboard'])->name('dashboard');
    Route::get('/proposals', [OrganizerController::class, 'proposals'])->name('proposals');
    Route::get('/proposals/create', [OrganizerController::class, 'createProposal'])->name('proposals.create');
    Route::post('/proposals', [OrganizerController::class, 'storeProposal'])->name('proposals.store');
    Route::get('/events', [OrganizerController::class, 'events'])->name('events');
    Route::get('/events/create', [OrganizerController::class, 'createEvent'])->name('events.create');
    Route::post('/events', [OrganizerController::class, 'storeEvent'])->name('events.store');
    Route::get('/events/{event}/edit', [OrganizerController::class, 'editEvent'])->name('events.edit');
    Route::put('/events/{event}', [OrganizerController::class, 'updateEvent'])->name('events.update');
    Route::get('/participants', [OrganizerController::class, 'participants'])->name('participants');
    Route::get('/participants/{event}/export', [OrganizerController::class, 'exportParticipants'])->name('participants.export');
    Route::patch('/participants/{registration}/status', [OrganizerController::class, 'updateParticipantStatus'])->name('participants.status');
    Route::get('/attendance', [OrganizerController::class, 'attendance'])->name('attendance');
    Route::patch('/attendance/{registration}/mark', [OrganizerController::class, 'markAttendance'])->name('attendance.mark');
    Route::get('/documentations', [OrganizerController::class, 'documentations'])->name('documentations');
    Route::post('/documentations', [OrganizerController::class, 'storeDocumentation'])->name('documentations.store');
    Route::get('/reports', [OrganizerController::class, 'paymentReport'])->name('reports');
    Route::post('/reports', [OrganizerController::class, 'storeReport'])->name('reports.store');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::patch('/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.role');
    Route::patch('/users/{user}/toggle-status', [AdminController::class, 'toggleUserStatus'])->name('users.toggle-status');
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::get('/venues', [AdminController::class, 'venues'])->name('venues');
    Route::post('/venues', [AdminController::class, 'storeVenue'])->name('venues.store');
    Route::put('/venues/{venue}', [AdminController::class, 'updateVenue'])->name('venues.update');
    Route::get('/proposals', [AdminController::class, 'proposals'])->name('proposals');
    Route::patch('/proposals/{proposal}/review', [AdminController::class, 'reviewProposal'])->name('proposals.review');
    Route::get('/events', [AdminController::class, 'events'])->name('events');
    Route::post('/events/{event}/approve', [AdminController::class, 'approveEvent'])->name('events.approve');
    Route::post('/events/{event}/reject', [AdminController::class, 'rejectEvent'])->name('events.reject');
    Route::patch('/events/{event}/status', [AdminController::class, 'updateEventStatus'])->name('events.status');
    Route::get('/documentations', [AdminController::class, 'documentations'])->name('documentations');
    Route::get('/reports', [AdminController::class, 'paymentReport'])->name('reports');
    Route::patch('/reports/{report}/review', [AdminController::class, 'reviewReport'])->name('reports.review');
    Route::get('/logs', [AdminController::class, 'logs'])->name('logs');
});