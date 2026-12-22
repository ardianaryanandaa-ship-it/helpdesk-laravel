<?php

use App\Http\Controllers\Backend\AgentController;
use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\PriorityController;
use App\Http\Controllers\Backend\ReportController;
use App\Http\Controllers\Backend\RolePermissionController;
use App\Http\Controllers\Backend\SlaController;
use App\Http\Controllers\Backend\TicketController;
use App\Http\Controllers\Backend\TicketStatusController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Frontend\LandingController;
use App\Http\Middleware\EnforceBackendIdleTimeout;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landingpage');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store']);
});

Route::middleware(['auth', EnforceBackendIdleTimeout::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::post('/session/activity', function () {
        return response()->noContent();
    })->name('session.activity');

    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('can:dashboard.view')->name('dashboard');
    Route::delete('/tickets/bulk-destroy', [TicketController::class, 'bulkDestroy'])->name('tickets.bulk-destroy');
    Route::resource('tickets', TicketController::class);
    Route::post('/tickets/{ticket}/comments', [TicketController::class, 'storeComment'])->name('tickets.comments.store');
    Route::post('/tickets/{ticket}/attachments', [TicketController::class, 'storeAttachment'])->name('tickets.attachments.store');
    Route::get('/tickets/{ticket}/attachments/{attachment}/download', [TicketController::class, 'downloadAttachment'])->name('tickets.attachments.download');
    Route::get('/users', [UserController::class, 'index'])->middleware('can:profile.manage')->name('users.index');
    Route::patch('/users/profile', [UserController::class, 'updateProfile'])->middleware('can:profile.manage')->name('users.profile.update');
    Route::patch('/users/password', [UserController::class, 'updatePassword'])->middleware('can:profile.manage')->name('users.password.update');

    Route::middleware('can:categories.manage')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['create', 'edit', 'show']);
        Route::resource('priorities', PriorityController::class)->except(['create', 'edit', 'show']);
        Route::get('/slas', [SlaController::class, 'index'])->name('slas.index');
        Route::put('/slas/{priority}', [SlaController::class, 'update'])->name('slas.update');
        Route::resource('ticket-statuses', TicketStatusController::class)->except(['create', 'edit', 'show']);
    });

    Route::middleware('can:users.manage')->group(function () {
        Route::get('/agents', [AgentController::class, 'index'])->name('agents.index');
        Route::patch('/agents/{user}/role', [AgentController::class, 'updateRole'])->name('agents.role.update');
        Route::post('/agents', [AgentController::class, 'store'])->name('agents.store');
        Route::patch('/agents/{user}', [AgentController::class, 'update'])->name('agents.update');
        Route::patch('/agents/{user}/status', [AgentController::class, 'toggleStatus'])->name('agents.status.toggle');
        Route::delete('/agents/{user}', [AgentController::class, 'destroy'])->name('agents.destroy');
    });

    Route::middleware('can:reports.view')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });

    Route::middleware('can:permissions.manage')->group(function () {
        Route::get('/permissions', [RolePermissionController::class, 'index'])->name('permissions.index');
        Route::put('/permissions', [RolePermissionController::class, 'update'])->name('permissions.update');
    });
});
