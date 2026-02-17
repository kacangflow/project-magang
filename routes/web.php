<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\StaffController; // ⭐ TAMBAHKAN INI


/*
|--------------------------------------------------------------------------
| PUBLIC PAGES
|--------------------------------------------------------------------------
*/

Route::view('/', 'home')->name('home');
Route::view('/services', 'services')->name('services');
Route::view('/booking', 'booking')->name('booking');
Route::view('/about', 'about');

/*
|--------------------------------------------------------------------------
| CONTACT FORM
|--------------------------------------------------------------------------
*/

Route::post('/contact', function () {
    return back()->with('success', 'Pesan terkirim');
});


/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {

    // ================= LOGIN =================
    Route::get('/login', [AuthController::class,'form'])->name('admin.login');
    Route::post('/login', [AuthController::class,'login']);

    Route::get('/register', [AuthController::class,'registerForm'])->name('admin.register');
    Route::post('/register', [AuthController::class,'registerStore'])->name('admin.register.store');


    /*
    |-------------------------------------------
    | PROTECTED (WAJIB LOGIN)
    |-------------------------------------------
    */
    Route::middleware('auth:admin')->group(function () {

        Route::view('/dashboard','admin.dashboard')->name('admin.dashboard');

        Route::get('/services', [ServiceController::class,'index'])->name('admin.services');

        Route::post('/services/store', [ServiceController::class, 'store'])->name('admin.services.store');

        Route::view('/customers','admin.customers')->name('admin.customers');
        Route::view('/technicians','admin.technicians')->name('admin.technicians');
        Route::view('/commissions','admin.commissions')->name('admin.commissions');
        Route::view('/spareparts','admin.spareparts')->name('admin.spareparts');
        Route::view('/debts','admin.debts')->name('admin.debts');
        Route::view('/invoices','admin.invoices')->name('admin.invoices');
        Route::view('/finance','admin.finance')->name('admin.finance');
        Route::view('/opname','admin.opname')->name('admin.opname');
        Route::view('/reports','admin.reports')->name('admin.reports');
        Route::view('/incidents','admin.incidents')->name('admin.incidents');

        /*
        |-------------------------------------------
        | STAFF MANAGEMENT (SETTINGS)
        |-------------------------------------------
        */

        Route::get('/settings', [StaffController::class,'index'])->name('admin.settings');
        Route::post('/staff', [StaffController::class,'store'])->name('staff.store');
        Route::patch('/staff/{staff}', [StaffController::class,'update'])->name('staff.update');
        Route::delete('/staff/{staff}', [StaffController::class,'destroy'])->name('staff.delete');
        Route::patch('/staff/{staff}/toggle', [StaffController::class,'toggle'])->name('staff.toggle');


        // LOGOUT
        Route::post('/logout', [AuthController::class,'logout'])->name('admin.logout');

    });

});