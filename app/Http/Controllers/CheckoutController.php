<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function process(Request $request){
        // 1 valida se o usuario preencheu tudo
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);
        
        // 2 Busca o usuario pelo email OU cria um novo
        $user = User::firstOrCreate(
            ['email' => $request->email], //O que buscar
            [
                'name' => $request->name,
                'password' => Hash::make(Str::random(12)) // Cria uma senha aleatoria
            ]
        );

        // 3 Cria o pedido como "Pendente"
        $order = Order::create([
            'user_id' => $user->id,
            'price' => 29.90,
            'status' => 'pending'
        ]);

        // 4 Redireciona para a tela do QR CODE
        return redirect()->route('payment.show', $order->id);
    }

    public function showPayment(Order $order){
        return view('payment', compact('order'));
    }
}
