<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineStore - Favoritos</title>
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
                <a href="{{ route('favorites.index') }}" class="text-[10px] font-black uppercase tracking-widest text-yellow-400 transition">Favoritos</a>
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
        <h1 class="text-3xl font-black uppercase tracking-tight mb-8">Meus Favoritos</h1>

        @if($favorites->isEmpty())
            <p class="text-gray-500 uppercase text-[10px] tracking-widest">Você não tem produtos favoritos.</p>
        @else
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-x-8 gap-y-12">
                @foreach($favorites as $favorite)
                <div class="group">
                    <a href="{{ route('product.show', $favorite->product->id) }}">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-900 mb-4 border border-gray-800 group-hover:border-yellow-400 transition">
                            @if($favorite->product->image)
                                <img src="{{ asset('storage/' . $favorite->product->image) }}" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-700 uppercase font-black text-[10px]">Sem Capa</div>
                            @endif
                        </div>
                        <h2 class="text-xs font-black uppercase tracking-tight group-hover:text-yellow-400 transition mb-1">{{ $favorite->product->name }}</h2>
                        <p class="text-yellow-400 font-black mb-3">R$ {{ number_format($favorite->product->price, 2, ',', '.') }}</p>
                    </a>
                    <div class="flex gap-2">
                        <form action="{{ route('cart.add', $favorite->product->id) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full py-2 bg-yellow-400 text-black text-[9px] font-black uppercase tracking-tighter hover:bg-yellow-300 transition">
                                + Carrinho
                            </button>
                        </form>
                        <form action="{{ route('favorites.remove', $favorite->product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-2 border border-gray-700 text-[9px] text-red-500 uppercase hover:border-red-500 transition">✕</button>
                        </form>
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