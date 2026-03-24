<?php

namespace App\Jobs;

use App\Models\Order;
use App\Mail\EbookPurchased;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendEbookEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $order;

    // Recebe o pedido quando a fila for chamada
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    // A cozinha trabalhando no plano de fundo
    public function handle(): void
    {
        try {
            EbookPurchased::send($this->order);

            // LOG: Mostra que o JOB foi concluido
            Log::info("JOB CONCLUÍDO: E-mail enviado com sucesso para " . $this->order->user->email);
        } catch (\Exception $e) {
            
            // LOG: Mostra que o JOB apresentou alguma falha
            Log::error("ERRO NO JOB: Falha ao enviar e-mail - " . $e->getMessage());
        }
    }
}