<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineStore - Carrinho</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#050a12] text-gray-100 min-h-screen">

    <nav class="bg-black text-white p-6 shadow-2xl border-b border-gray-800">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="text-3xl font-black tracking-tighter uppercase italic">
                Cine<span class="text-yellow-400">Store</span>
            </a>
            <div class="space-x-6 flex items-center">
                <a href="{{ route('cart.index') }}" class="text-[10px] font-black uppercase tracking-widest hover:text-yellow-400 transition">Carrinho</a>
                <a href="{{ route('favorites.index') }}" class="text-[10px] font-black uppercase tracking-widest hover:text-gray-400 transition">Favoritos</a>
                <a href="{{ route('orders.index') }}" class="text-[10px] font-black uppercase tracking-widest hover:text-gray-400 transition">Pedidos</a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-[10px] font-black uppercase tracking-widest hover:text-gray-400 transition">Sair</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container mx-auto p-8">
        <a href="/" class="text-[10px] text-gray-500 uppercase tracking-widest hover:text-yellow-400 mb-8 inline-block">← Voltar ao catálogo</a>
        <h1 class="text-3xl font-black uppercase tracking-tight mb-8">Meu Carrinho</h1>

        @if($cart->items->isEmpty())
            <p class="text-gray-500 uppercase text-[10px] tracking-widest">Seu carrinho está vazio.</p>
        @else
            <div class="border border-gray-800">
                <table class="w-full">
                    <thead class="border-b border-gray-800">
                        <tr>
                            <th class="p-4 text-left text-[10px] uppercase tracking-widest text-gray-500">Produto</th>
                            <th class="p-4 text-left text-[10px] uppercase tracking-widest text-gray-500">Preço</th>
                            <th class="p-4 text-left text-[10px] uppercase tracking-widest text-gray-500">Quantidade</th>
                            <th class="p-4 text-left text-[10px] uppercase tracking-widest text-gray-500">Subtotal</th>
                            <th class="p-4"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cart->items as $item)
                        <tr class="border-b border-gray-800">
                            <td class="p-4 font-black uppercase text-sm">{{ $item->product->name }}</td>
                            <td class="p-4 text-yellow-400 font-black">R$ {{ number_format($item->product->price, 2, ',', '.') }}</td>
                            <td class="p-4">
                                <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                        class="w-16 bg-black border border-gray-700 text-white px-2 py-1 text-center">
                                    <button type="submit" class="text-[10px] text-yellow-400 uppercase tracking-widest hover:underline">Ok</button>
                                </form>
                            </td>
                            <td class="p-4 font-black">R$ {{ number_format($item->product->price * $item->quantity, 2, ',', '.') }}</td>
                            <td class="p-4">
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-[10px] text-red-500 uppercase tracking-widest hover:underline">Remover</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-8 text-right">
                <p class="text-2xl font-black uppercase mb-6">
                    Total: <span class="text-yellow-400">R$ {{ number_format($cart->items->sum(fn($i) => $i->product->price * $i->quantity), 2, ',', '.') }}</span>
                </p>
                <a href="{{ route('orders.checkout') }}" class="bg-yellow-400 text-black text-[10px] font-black uppercase tracking-widest py-3 px-8 hover:bg-yellow-300 transition">
                    Finalizar Compra →
                </a>
            </div>
        @endif
    </main>

    <footer class="mt-20 border-t border-gray-900 p-12 text-center">
        <p class="text-[9px] uppercase tracking-[0.4em] text-gray-700 font-black">CineStore / Premium DVD Collection</p>
    </footer>
</body>
</html>