<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\FestivalController;
use App\Http\Controllers\FoodOrderController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ============================================
// PUBLIC ROUTES
// ============================================
Route::get('/', [UserController::class, 'index'])->name('home');
Route::get('/festivals/{festival}', [UserController::class, 'showFestival'])->name('festivals.show');

// ============================================
// USER AUTH ROUTES
// ============================================
Route::middleware('guest')->group(function () {
    Route::get('/register', [UserAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [UserAuthController::class, 'register']);
    Route::get('/login', [UserAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [UserAuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [UserAuthController::class, 'logout'])->name('logout');
    
    // User protected routes
    Route::get('/checkout/{festival}', [UserController::class, 'showCheckout'])->name('festivals.checkout');
    Route::post('/checkout/{festival}', [UserController::class, 'checkout']);
    Route::post('/claim-free-ticket/{festival}', [UserController::class, 'claimFreeTicket'])->name('festivals.claim-free');
    Route::get('/tickets/my-tickets', [UserController::class, 'myTickets'])->name('tickets.my-tickets');
    Route::get('/orders/history', [UserController::class, 'orderHistory'])->name('orders.history');
    
    // Food order routes
    Route::get('/food/pre-order/{festival}', [FoodOrderController::class, 'showPreOrder'])->name('food.pre-order');
    Route::post('/food/checkout/{festival}', [FoodOrderController::class, 'checkout'])->name('food.checkout');
    Route::get('/food/history', [FoodOrderController::class, 'history'])->name('food.history');
    
    // Invoice routes
    Route::get('/invoices/ticket/{order}', [InvoiceController::class, 'ticketInvoice'])->name('invoices.ticket');
    Route::get('/invoices/ticket/{order}/download', [InvoiceController::class, 'downloadTicketInvoice'])->name('invoices.ticket.download');
    Route::get('/invoices/food/{foodOrder}', [InvoiceController::class, 'foodInvoice'])->name('invoices.food');
    Route::get('/invoices/food/{foodOrder}/download', [InvoiceController::class, 'downloadFoodInvoice'])->name('invoices.food.download');
});

// ============================================
// ADMIN AUTH ROUTES
// ============================================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login']);
    });

    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        
        // Admin Dashboard
        Route::get('/dashboard', function () {
            $festivals = \App\Models\Festival::count();
            $orders = \App\Models\Order::count();
            $foodOrders = \App\Models\FoodOrder::count();
            return view('admin.dashboard', compact('festivals', 'orders', 'foodOrders'));
        })->name('dashboard');
        
        // Festival CRUD
        Route::resource('festivals', FestivalController::class);
        
        // Ticket CRUD (nested under festival)
        Route::prefix('festivals/{festival}')->name('festivals.')->group(function () {
            Route::resource('tickets', TicketController::class)->except(['index', 'show']);
            Route::get('tickets', [TicketController::class, 'index'])->name('tickets.index');
        });
        
        // Tenant CRUD (nested under festival)
        Route::prefix('festivals/{festival}')->name('festivals.')->group(function () {
            Route::resource('tenants', TenantController::class)->except(['index', 'show']);
            Route::get('tenants', [TenantController::class, 'index'])->name('tenants.index');
        });
        
        // Menu CRUD (nested under tenant)
        Route::prefix('tenants/{tenant}')->name('tenants.')->group(function () {
            Route::resource('menus', MenuController::class)->except(['index', 'show']);
            Route::get('menus', [MenuController::class, 'index'])->name('menus.index');
        });
    });
});
