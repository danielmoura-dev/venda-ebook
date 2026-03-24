<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use App\Mail\EbookPurchased;
use Illuminate\Support\Facades\Log;
use App\Jobs\SendEbookEmail;

class WebhookController extends Controller
{
    public function handle(Request $request)
    {
        // O Mercado Pago manda o ID do pagamento dentro de um campo 'data.id'
        $paymentId = $request->input('data.id');

        // LOG: REGISTRA QUE O MP BATEU NA PORTA
        Log::info("Webhook recebido do Mercado Pago. ID do pagamento: {$paymentId}");

        if ($paymentId) {
            // Consultamos a API do MP para ter certeza de que esse pagamento é real (Segurança!)
            $response = Http::withToken(env('MERCADOPAGO_ACCESS_TOKEN'))
                ->get("https://api.mercadopago.com/v1/payments/{$paymentId}");

            if ($response->successful()) {
                $paymentData = $response->json();

                // Se o status for "approved" (aprovado)
                if ($paymentData['status'] === 'approved') {
                    // Encontramos o pedido no nosso banco de dados usando o mp_id
                    $order = Order::where('mp_id', $paymentId)->first();

                    if ($order && $order->status !== 'approved') {
                        // Atualizamos o banco para Aprovado!
                        $order->update(['status' => 'approved']);

                        // LOG: Registra o sucesso
                        Log::info("Pedido #{$order->id} aprovado com sucesso!");

                        SendEbookEmail::dispatch($order);
                    } else {
                        // LOG: Se o pedido ja tava aprovado ou nao foi encontrado
                        Log::warning("Aviso: Pedido para o pagamento {$paymentId} já estava aprovado ou nao foi econtrado.");

                    }
                }
            } else {
                // LOG: Se a API do MP falhar
                Log::error("Falha ao consultar a API para o pagamento {$paymentId}");
            }
        }

        // Temos que responder com 200 OK rápido, senão o MP tenta enviar de novo
        return response()->json(['status' => 'sucesso'], 200);
    }
}