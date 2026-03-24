<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;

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
            'price' => 00.01,
            'status' => 'pending'
        ]);

        // 4 Redireciona para a tela do QR CODE
        return redirect()->route('payment.show', $order->id);
    }

    public function showPayment(Order $order){
        // 1. Faz a requisição POST para a API do MP (Agora com a Chave de Idempotência!)
        $response = Http::withToken(env('MERCADOPAGO_ACCESS_TOKEN'))
        ->withHeaders([
            'X-Idempotency-Key' => (string) Str::uuid()
        ])
        ->post('https://api.mercadopago.com/v1/payments', [
            'transaction_amount' => (float) $order->price,
            'description' => 'E-book Aprenda Laravel',
            'payment_method_id' => 'pix',
            'payer' => [
                'email' => $order->user->email,
            ]
        ]);

        // 2. Se a requisição deu certo, pegamos os dados do PIX
        if($response->successful()){
            $pagamento = $response->json();

            // 3. Salvamos o ID do MP no nosso banco para usar com o WEBHOOK
            $order->update(['mp_id' => $pagamento['id']]);

            // 4. Pegamos a imagem do QR CODE e o código COPIA E COLA
            $qrCodeBase64 = $pagamento['point_of_interaction']['transaction_data']['qr_code_base64'];
            $qrCodeCopiaECola = $pagamento['point_of_interaction']['transaction_data']['qr_code'];

            return view('payment', compact('order', 'qrCodeBase64', 'qrCodeCopiaECola'));
        }

        // Se falhar de novo, ele vai parar aqui e te mostrar o novo erro
        dd([
            'status_http' => $response->status(),
            'erro_do_mercado_pago' => $response->json()
        ]);
    }
}
