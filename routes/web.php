
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DashboardController;

Route::get('/', function(){ return redirect('/dashboard'); });

Route::middleware(['auth'])->group(function(){
    Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
    Route::resource('orders', OrderController::class);
    Route::get('orders/{id}/status',[OrderController::class,'updateStatus']);
});

require __DIR__.'/auth.php';
