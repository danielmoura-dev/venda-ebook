<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compre Meu E-book</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">

    <div class="max-w-4xl w-full bg-white shadow-xl rounded-lg overflow-hidden flex flex-col md:flex-row">
        <div class="md:w-1/2 bg-blue-600 p-8 text-white flex flex-col justify-center">
            <h1 class="text-4xl font-bold mb-4">Aprenda Laravel do Zero</h1>
            <p class="text-lg mb-6">O e-book definitivo para você dominar o framework mais amado do mercado e construir sistemas incríveis.</p>
            <div class="text-3xl font-extrabold">R$ 29,90</div>
        </div>

        <div class="md:w-1/2 p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Finalize sua compra</h2>

            <form action="/checkout" method="POST" class="space-y-4">
                @csrf 

                <div>
                    <label class="block text-sm font-medium text-gray-700">Nome Completo</label>
                    <input type="text" name="name" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">E-mail (Para receber o E-book)</label>
                    <input type="email" name="email" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                </div>

                <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-lg font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    Comprar com Pix
                </button>
            </form>
            <p class="mt-4 text-xs text-gray-500 text-center">Pagamento 100% seguro via Mercado Pago.</p>
        </div>
    </div>

</body>
</html>