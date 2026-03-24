<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento Pix</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen py-10">
    <div class="max-w-md w-full bg-white shadow-xl rounded-lg p-8 text-center">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Quase lá, {{ $order->user->name }}!</h1>
        <p class="text-gray-600 mb-6">Pague o valor de <strong>R$ {{ number_format($order->price, 2, ',', '.') }}</strong> para receber o e-book no e-mail: <br><span class="text-blue-600">{{ $order->user->email }}</span></p>

        @if(isset($qrCodeBase64))
            <div class="p-6 bg-gray-50 border border-gray-200 rounded-md flex flex-col items-center">
                <p class="text-sm font-semibold text-gray-700 mb-4">Escaneie o QR Code abaixo:</p>

                <img src="data:image/jpeg;base64,{{ $qrCodeBase64 }}" alt="QR Code Pix" class="w-48 h-48 border rounded shadow-sm">

                <p class="text-sm font-semibold text-gray-700 mt-6 mb-2">Ou use o Pix Copia e Cola:</p>

                <input type="text" value="{{ $qrCodeCopiaECola }}" readonly class="w-full text-xs text-gray-500 border border-gray-300 rounded p-2 bg-gray-100 text-center" onclick="this.select();">
                <p class="text-xs text-green-600 mt-2">Clique no texto acima para copiar.</p>
            </div>
        @else
            <p class="text-red-500">Erro ao carregar o pagamento.</p>
        @endif
    </div>
</body>
</html>