<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineStore - Novo Endereço</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#050a12] text-gray-100 min-h-screen">

    <nav class="bg-black text-white p-6 shadow-2xl border-b border-gray-800">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="text-3xl font-black tracking-tighter uppercase italic">
                Cine<span class="text-yellow-400">Store</span>
            </a>
            <div class="space-x-6 flex items-center">
                <a href="{{ route('cart.index') }}" class="text-[10px] font-black uppercase tracking-widest hover:text-gray-400 transition">Carrinho</a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-[10px] font-black uppercase tracking-widest hover:text-gray-400 transition">Sair</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container mx-auto p-8 max-w-lg">
        <a href="{{ route('orders.checkout') }}" class="text-[10px] text-gray-500 uppercase tracking-widest hover:text-yellow-400 mb-8 inline-block">← Voltar</a>
        <h1 class="text-3xl font-black uppercase tracking-tight mb-8">Novo Endereço</h1>

        <form action="{{ route('addresses.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-[10px] uppercase tracking-widest text-gray-500 mb-2">Rua</label>
                <input type="text" name="street" required
                    class="w-full bg-black border border-gray-800 text-white px-4 py-3 text-sm focus:outline-none focus:border-yellow-400">
            </div>
            <div class="flex gap-4">
                <div class="flex-1">
                    <label class="block text-[10px] uppercase tracking-widest text-gray-500 mb-2">Número</label>
                    <input type="text" name="number" required
                        class="w-full bg-black border border-gray-800 text-white px-4 py-3 text-sm focus:outline-none focus:border-yellow-400">
                </div>
                <div class="flex-1">
                    <label class="block text-[10px] uppercase tracking-widest text-gray-500 mb-2">Complemento</label>
                    <input type="text" name="complement"
                        class="w-full bg-black border border-gray-800 text-white px-4 py-3 text-sm focus:outline-none focus:border-yellow-400">
                </div>
            </div>
            <div class="flex gap-4">
                <div class="flex-1">
                    <label class="block text-[10px] uppercase tracking-widest text-gray-500 mb-2">Cidade</label>
                    <input type="text" name="city" required
                        class="w-full bg-black border border-gray-800 text-white px-4 py-3 text-sm focus:outline-none focus:border-yellow-400">
                </div>
                <div class="flex-1">
                    <label class="block text-[10px] uppercase tracking-widest text-gray-500 mb-2">Estado</label>
                    <input type="text" name="state" required
                        class="w-full bg-black border border-gray-800 text-white px-4 py-3 text-sm focus:outline-none focus:border-yellow-400">
                </div>
            </div>
            <div>
                <label class="block text-[10px] uppercase tracking-widest text-gray-500 mb-2">CEP</label>
                <input type="text" name="zip_code" required
                    class="w-full bg-black border border-gray-800 text-white px-4 py-3 text-sm focus:outline-none focus:border-yellow-400">
            </div>
            <button type="submit" class="w-full bg-yellow-400 text-black text-[10px] font-black uppercase tracking-widest py-4 hover:bg-yellow-300 transition mt-2">
                Salvar Endereço →
            </button>
        </form>
    </main>

    <footer class="mt-20 border-t border-gray-900 p-12 text-center">
        <p class="text-[9px] uppercase tracking-[0.4em] text-gray-700 font-black">CineStore / Premium DVD Collection</p>
    </footer>
</body>
</html>