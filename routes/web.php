<?php

use App\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//Rota que recebe os dados do formulario
Route::post('/checkout', [CheckoutController::class, 'process']);


//Rota que mostra a tela de pagamento
Route::get('/pagamento/{order}', [CheckoutController::class, 'showPayment'])->name('payment.show');
