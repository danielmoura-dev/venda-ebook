<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">
    <div class="max-w-md w-full bg-white shadow-xl rounded-lg p-8 text-center">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Quase lá, {{ $order->user->name }}!</h1>
        <p class="text-gray-600 mb-6">Seu pedido #{{ $order->id }} no valor de R$ {{ number_format($order->price, 2, ',', '.') }} foi criado.</p>

        <div class="p-6 bg-gray-100 border-2 border-dashed border-gray-300 rounded-md">
            <p class="text-sm text-gray-500">Na próxima fase, o QR Code do Mercado Pago vai aparecer aqui!</p>
        </div>
    </div>
</body>
</html>