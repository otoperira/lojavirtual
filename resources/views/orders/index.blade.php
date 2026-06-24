<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineStore - Meus Pedidos</title>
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
                <a href="{{ route('favorites.index') }}" class="text-[10px] font-black uppercase tracking-widest hover:text-gray-400 transition">Favoritos</a>
                <a href="{{ route('orders.index') }}" class="text-[10px] font-black uppercase tracking-widest text-yellow-400 transition">Pedidos</a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-[10px] font-black uppercase tracking-widest hover:text-gray-400 transition">Sair</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container mx-auto p-8">
        <a href="/" class="text-[10px] text-gray-500 uppercase tracking-widest hover:text-yellow-400 mb-8 inline-block">← Voltar ao catálogo</a>
        <h1 class="text-3xl font-black uppercase tracking-tight mb-8">Meus Pedidos</h1>

        @if($orders->isEmpty())
            <p class="text-gray-500 uppercase text-[10px] tracking-widest">Você ainda não fez nenhum pedido.</p>
        @else
            <div class="space-y-4">
                @foreach($orders as $order)
                <div class="border border-gray-800 p-6 flex justify-between items-center hover:border-yellow-400 transition">
                    <div>
                        <p class="font-black uppercase text-sm mb-1">Pedido #{{ $order->id }}</p>
                        <p class="text-[10px] text-gray-500 uppercase tracking-widest">{{ $order->created_at->format('d/m/Y') }}</p>
                        <p class="text-[10px] uppercase tracking-widest mt-1 {{ $order->status == 'confirmed' ? 'text-green-400' : 'text-yellow-400' }}">
                            {{ $order->status == 'confirmed' ? 'Confirmado' : 'Pendente' }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="font-black text-yellow-400 text-xl mb-2">R$ {{ number_format($order->total, 2, ',', '.') }}</p>
                        <a href="{{ route('orders.show', $order->id) }}" class="text-[10px] uppercase tracking-widest text-gray-400 hover:text-yellow-400 transition">Ver detalhes →</a>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </main>

    <footer class="mt-20 border-t border-gray-900 p-12 text-center">
        <p class="text-[9px] uppercase tracking-[0.4em] text-gray-700 font-black">CineStore / Premium DVD Collection</p>
    </footer>
</body>
</html>