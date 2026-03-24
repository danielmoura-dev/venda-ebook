<?php

namespace App\Mail;

use App\Models\Order;
use Resend\Laravel\Facades\Resend;

class EbookPurchased
{
    public static function send(Order $order)
    {
        // Aqui disparamos o e-mail usando a API do Resend
        Resend::emails()->send([
            // O Resend exige que testes gratuitos sejam enviados por este e-mail 'onboarding':
            'from' => 'Acme <onboarding@resend.dev>', 
            'to' => [$order->user->email],
            'subject' => 'Seu E-book Chegou!',
            'html' => "
                <div style='font-family: Arial, sans-serif; padding: 20px; color: #333;'>
                    <h1>Olá, {$order->user->name}!</h1>
                    <p>O seu pagamento do pedido #{$order->id} foi aprovado com sucesso.</p>
                    <p>Aqui está o link para baixar o seu E-book Aprenda Laravel:</p>
                    <br>
                    <a href='https://laravel.com/docs' style='padding: 12px 24px; background-color: #2563eb; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;'>Baixar E-book</a>
                    <br><br>
                    <p>Bons estudos e muito sucesso!</p>
                </div>
            ",
        ]);
    }
}