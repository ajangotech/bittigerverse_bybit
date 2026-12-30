<?php

use App\Http\Controllers\AdsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompetitorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DigitalOceanController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MarkPaidController;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;


Route::get('/', [AuthController::class, 'viewLogin'])->name('login.form');
Route::post('/', [AuthController::class, 'login'])->name('login');

Route::get('/register', [AuthController::class, 'viewRegister'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::middleware('auth')->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/ads', [AdsController::class, 'manageAds'])->name('manageads');
    Route::get('/dashboard/adslist', [AdsController::class, 'manageAdsList'])->name('manageadslist');
    Route::post('/dashboard/ads/store', [AdsController::class, 'store']);
    Route::post('/dashboard/ads/update-price', [AdsController::class, 'updatePrice']);
    Route::delete('/dashboard/ads/{id}', [AdsController::class, 'destroy']);

    Route::get('/dashboard/users', [UserController::class, 'index'])->name('dashboard.users');

    Route::get('/dashboard/droplets', [DigitalOceanController::class, 'index'])
        ->name('dashboard.droplets');

    Route::post('/dashboard/droplets/{id}/restart', [DigitalOceanController::class, 'restart'])
        ->name('dashboard.droplets.restart');

    Route::post('/dashboard/droplets/{id}/power-cycle', [DigitalOceanController::class, 'powerCycle'])
        ->name('dashboard.droplets.power-cycle');
    
    Route::post('/dashboard/users/{id}/status', [UserController::class, 'updateStatus']);
    Route::post('/dashboard/users', [UserController::class, 'store']);
    Route::delete('/dashboard/users/{id}', [UserController::class, 'destroy']);

    Route::get('/dashboard/payments', [PaymentController::class, 'index'])->name('dashboard.payments');

    Route::get('/dashboard/orders', [OrdersController::class, 'orders'])->name('dashboard.orders');
    Route::post('/dashboard/orders/{orderId}/mark-paid', [OrdersController::class, 'markPaid'])->name('dashboard.orders.mark-paid');

    Route::get('/dashboard/mark-paid', [MarkPaidController::class, 'page'])->name('dashboard.mark-paid');
    Route::get('/dashboard/mark-paid/status', [MarkPaidController::class, 'status'])->name('dashboard.mark-paid.status');
    Route::post('/dashboard/mark-paid/toggle', [MarkPaidController::class, 'toggle'])->name('dashboard.mark-paid.toggle');
    Route::post('/dashboard/mark-paid/run', [MarkPaidController::class, 'runNow'])->name('dashboard.mark-paid.run');

    Route::post('/competitors/store', [CompetitorController::class, 'store'])->name('dashboard.com.store');

    Route::post('/competitors/update-price', [CompetitorController::class, 'updatePrice'])->name('competitors.updatePrice');

    Route::get('/dashboard/competitor', [CompetitorController::class, 'competitor'])->name('dashboard.competitor');

    Route::get('/dashboard/competitorpro', [CompetitorController::class, 'competitorpro'])->name('dashboard.competitorpro');
    Route::get('/dashboard/competitorpro/status', [CompetitorController::class, 'competitorProStatus'])->name('dashboard.competitorpro.status');
    Route::post('/dashboard/competitorpro/save', [CompetitorController::class, 'saveCompetitorPro'])->name('dashboard.competitorpro.save');
    Route::post('/dashboard/competitorpro/toggle', [CompetitorController::class, 'toggleCompetitorPro'])->name('dashboard.competitorpro.toggle');

    Route::get('/dashboard/switchmerchant', [CompetitorController::class, 'switchmerchant'])->name('dashboard.switchmerchant');

    Route::get('/dashboard/toppercopier', [CompetitorController::class, 'toppercopier'])->name('dashboard.toppercopier');

    Route::get('/dashboard/toppercopier2', [CompetitorController::class, 'toppercopier2'])->name('dashboard.toppercopier2');

    Route::post('/dashboard/change-password', [DashboardController::class, 'changePassword'])->middleware('auth');

    Route::post('/logout', [DashboardController::class, 'logout'])->name('logout');
});