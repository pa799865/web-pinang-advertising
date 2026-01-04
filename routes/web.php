<?php

use App\Models\PricingCard;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    $pcs = PricingCard::with('pricingLists')->get();
    return view('index', compact('pcs'));
});
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

Route::post('/login/post', [AuthController::class, 'login'])->name('login.post');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin', function () {
        $pcs = PricingCard::with('pricingLists')->get();
        return view('admin.index', compact('pcs'));
    })->name('admin.index');
    Route::get('/admin/tambah-card',function(){
        return view('admin.tambah_card');
    })->name('admin.tambah.card.form');
    Route::post('/admin/tambah-card/post', [AdminController::class, 'tambahCard'])->name('admin.tambah.card.post');
    Route::get('/admin/edit-card/{id}', [AdminController::class, 'editCardForm'])->name('admin.edit.card.form');
    Route::put('/admin/edit-card/{id}/post', [AdminController::class, 'editCard'])->name('admin.edit.card.post');
    Route::delete('/admin/hapus-card/{id}', [AdminController::class, 'hapusCard'])->name('admin.hapus.card');
    Route::get('/admin/tambah-list', function(){
        $pcs = PricingCard::with('pricingLists')->get();
        return view('admin.tambah_list', compact('pcs'));
    })->name('admin.tambah.list.form');
    Route::post('/admin/tambah-list/post', [AdminController::class, 'tambahList'])->name('admin.tambah.list.post');
    Route::get('/admin/edit-list/{id}', [AdminController::class, 'editListForm'])->name('admin.edit.list.form');
    Route::put('/admin/edit-list/{id}/post', [AdminController::class, 'editList'])->name('admin.edit.list.post');
    Route::delete('/admin/hapus-list/{id}', [AdminController::class, 'hapusList'])->name('admin.hapus.list');
});
