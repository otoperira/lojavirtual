<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - CineStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#050a12] text-gray-100 min-h-screen">

    <nav class="bg-black text-white p-6 shadow-2xl border-b border-gray-800">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="text-3xl font-black tracking-tighter uppercase italic">
                Cine<span class="text-yellow-400">Store</span>
            </a>
            <div class="space-x-6 flex items-center">
                @auth
                    <a href="{{ route('cart.index') }}" class="text-[10px] font-black uppercase tracking-widest hover:text-gray-400 transition">Carrinho</a>
                    <a href="{{ route('favorites.index') }}" class="text-[10px] font-black uppercase tracking-widest hover:text-gray-400 transition">Favoritos</a>
                    <a href="{{ route('orders.index') }}" class="text-[10px] font-black uppercase tracking-widest hover:text-gray-400 transition">Pedidos</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-[10px] font-black uppercase tracking-widest hover:text-gray-400 transition">Sair</button>
                    </form>
                @else
                    <a href="{{ url('/login') }}" class="text-[10px] font-black uppercase tracking-widest hover:text-gray-400 transition">Entrar</a>
                    <a href="{{ url('/register') }}" class="px-5 py-2 bg-white text-black text-[10px] font-black uppercase rounded-sm hover:bg-yellow-400 transition">Criar Conta</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container mx-auto p-8">
        <a href="/" class="text-[10px] text-gray-500 uppercase tracking-widest hover:text-yellow-400 mb-8 inline-block">← Voltar ao catálogo</a>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mt-4">
            <div class="aspect-[2/3] overflow-hidden bg-gray-900 border border-gray-800 shadow-2xl">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-700 uppercase font-black">Sem Capa</div>
                @endif
            </div>

            <div class="flex flex-col justify-center space-y-6">
                <p class="text-[10px] text-yellow-400 uppercase tracking-widest font-black">
                    {{ $product->type->name }} @if($product->year) · {{ $product->year }} @endif
                </p>
                <h1 class="text-4xl font-black uppercase tracking-tight leading-tight">{{ $product->name }}</h1>
                <p class="text-gray-400 leading-relaxed">{{ $product->description }}</p>
                <p class="text-4xl font-black text-yellow-400">R$ {{ number_format($product->price, 2, ',', '.') }}</p>
                <p class="text-[10px] text-gray-500 uppercase">Estoque: {{ $product->quantity }} unidades</p>

                <div class="flex gap-4 pt-4">
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-8 py-3 bg-yellow-400 text-black text-[10px] font-black uppercase tracking-widest hover:bg-yellow-300 transition">
                            Adicionar ao Carrinho
                        </button>
                    </form>

                    <form action="{{ route('favorites.add', $product->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-8 py-3 border border-gray-700 text-[10px] font-black uppercase tracking-widest hover:border-yellow-400 hover:text-yellow-400 transition">
                            ♡ Favoritar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <footer class="mt-20 border-t border-gray-900 p-12 text-center">
        <p class="text-[9px] uppercase tracking-[0.4em] text-gray-700 font-black mb-2">CineStore / Premium DVD Collection</p>
        <p class="text-[8px] text-gray-800 uppercase">&copy; {{ date('Y') }} - Todos os direitos reservados</p>
    </footer>
</body>
</html>