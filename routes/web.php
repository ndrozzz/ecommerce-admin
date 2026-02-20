<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// ADMIN
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ActivityLogController;

// CUSTOMER
use App\Http\Controllers\Customer\ProductController as CustomerProductController;

// MODEL
use App\Models\Product;

/*
|--------------------------------------------------------------------------
| PUBLIC (LANDING PAGE)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

/*
|--------------------------------------------------------------------------
| REDIRECT DASHBOARD SETELAH LOGIN (FLOWCHART)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->get('/dashboard', function (Request $request) {

    if ($request->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($request->user()->role === 'customer') {
        return redirect()->route('customer.dashboard');
    }

    abort(403, 'Role tidak dikenali');

})->name('dashboard');

/*
|--------------------------------------------------------------------------
| ADMIN AREA (ADMIN ONLY)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |------------------------
        | DASHBOARD ADMIN
        |------------------------
        */
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        /*
        |------------------------
        | CRUD PRODUK (ADMIN)
        |------------------------
        */
        Route::resource('products', AdminProductController::class);

        /*
        |------------------------
        | FITUR KEAMANAN ADMIN
        |------------------------
        */
        Route::get('/security', function () {
            return view('admin.security.index');
        })->name('security.index');

        Route::get('/security/change-password', function () {
            return view('admin.security.change-password');
        })->name('security.password');

        // ACTIVITY LOG (PAKAI CONTROLLER)
        Route::get('/security/activity-log', [ActivityLogController::class, 'index'])
            ->name('security.log');
    });

/*
|--------------------------------------------------------------------------
| CUSTOMER AREA (CUSTOMER ONLY)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        /*
        |------------------------
        | DASHBOARD CUSTOMER
        |------------------------
        */
        Route::get('/dashboard', function () {

            // tampilkan produk aktif
            $products = Product::where('is_active', true)->latest()->get();

            return view('customer.dashboard', compact('products'));

        })->name('dashboard');

        /*
        |------------------------
        | LIHAT PRODUK (READ ONLY)
        |------------------------
        */
        Route::get('/products', [CustomerProductController::class, 'index'])
            ->name('products.index');

        Route::get('/products/{product}', [CustomerProductController::class, 'show'])
            ->name('products.show');
    });

/*
|--------------------------------------------------------------------------
| AUTH & PROFILE (BREEZE)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
require __DIR__.'/profile.php';
