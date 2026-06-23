<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\KelolaUser;
use App\Http\Controllers\Admin\KelolaTemplate;
use App\Http\Controllers\Admin\LaporanPenggunaanController;
use App\Http\Controllers\Admin\StatistiksController;
use App\Http\Controllers\Admin\VerifikasiEditor;
use App\Http\Controllers\Admin\SubscriptionPlanController;


use App\Http\Controllers\Editor\EditorController;

use App\Http\Controllers\User\EditorRequest;
use App\Http\Controllers\User\TemplateUserController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\PortfolioViewController;
use App\Http\Controllers\User\SubscriptionController;

use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/cek-login', function () {
    //
});
Route::post('/midtrans/callback',
    [SubscriptionController::class,'callback'])
    ->name('midtrans.callback');
Route::get('/user', function () {
    return view('user.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:Admin'])->group(function(){
    Route::resource('admin', AdminController::class);
    Route::resource('kelolauser', KelolaUser::class);
    Route::resource('KelolaTemplate', KelolaTemplate::class);
    Route::resource('VerifikasiEditor', VerifikasiEditor::class);
     Route::resource('subscription-plan', SubscriptionPlanController::class);
     Route::get('/admintransactions', [SubscriptionPlanController::class,'transactions'])->name('admin.transactions.index');
     Route::put('/admin/transactions/{id}/approve', [SubscriptionPlanController::class, 'approve'])->name('admin.transactions.approve');

});
Route::middleware(['auth', 'role:User'])->group(function(){
    Route::resource('user', UserController::class);
    Route::resource('FromEditor', EditorRequest::class);
    Route::resource('Template', TemplateUserController::class);
    Route::get(
    '/template/{id}/download',
    [TemplateUserController::class, 'download']
    )->name('Template.download');
    Route::get('/templates/filter', [TemplateUserController::class, 'filter']);
    Route::get('/subscription', [SubscriptionController::class,'index'])->name('subscription.index');

    Route::post('/subscription/checkout',
        [SubscriptionController::class,'checkout'])
        ->name('subscription.checkout');

    Route::get('/subscription/status',
        [SubscriptionController::class,'status'])
        ->name('subscription.status');

    Route::get('/subscription/history',
        [SubscriptionController::class,'history'])
        ->name('subscription.history');

    Route::post('/subscription/cancel',
        [SubscriptionController::class,'cancel'])
        ->name('subscription.cancel');
});
Route::middleware(['auth', 'role:Editor'])->group(function(){
    Route::resource('editor', EditorController::class);
    
});

require __DIR__.'/auth.php';
