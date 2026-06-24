<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineStore - Pagamento</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#050a12] text-gray-100 min-h-screen">

    <nav class="bg-black text-white p-6 shadow-2xl border-b border-gray-800">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="text-3xl font-black tracking-tighter uppercase italic">
                Cine<span class="text-yellow-400">Store</span>
            </a>
            <div class="space-x-6 flex items-center">
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-[10px] font-black uppercase tracking-widest hover:text-gray-400 transition">Sair</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container mx-auto p-8 max-w-lg">
        <h1 class="text-3xl font-black uppercase tracking-tight mb-8">Pagamento</h1>

        <p class="text-[10px] uppercase tracking-widest text-gray-500 mb-2">Total do pedido</p>
        <p class="text-4xl font-black text-yellow-400 mb-8">R$ {{ number_format($order->total, 2, ',', '.') }}</p>

        <form action="{{ route('payment.store', $order->id) }}" method="POST" class="space-y-4">
            @csrf
            <h2 class="text-[10px] uppercase tracking-widest text-gray-500 mb-4">Selecione o método de pagamento</h2>

            <label class="flex items-center gap-4 border border-gray-800 p-4 cursor-pointer hover:border-yellow-400 transition">
                <input type="radio" name="method" value="cartao" required class="accent-yellow-400">
                <span class="font-black uppercase text-sm">💳 Cartão de Crédito</span>
            </label>

            <label class="flex items-center gap-4 border border-gray-800 p-4 cursor-pointer hover:border-yellow-400 transition">
                <input type="radio" name="method" value="boleto" class="accent-yellow-400">
                <span class="font-black uppercase text-sm">🧾 Boleto Bancário</span>
            </label>

            <label class="flex items-center gap-4 border border-gray-800 p-4 cursor-pointer hover:border-yellow-400 transition">
                <input type="radio" name="method" value="pix" class="accent-yellow-400">
                <span class="font-black uppercase text-sm">⚡ PIX</span>
            </label>

            <button type="submit" class="w-full bg-yellow-400 text-black text-[10px] font-black uppercase tracking-widest py-4 hover:bg-yellow-300 transition mt-4">
                Confirmar Pagamento →
            </button>
        </form>
    </main>

    <footer class="mt-20 border-t border-gray-900 p-12 text-center">
        <p class="text-[9px] uppercase tracking-[0.4em] text-gray-700 font-black">CineStore / Premium DVD Collection</p>
    </footer>
</body>
</html>