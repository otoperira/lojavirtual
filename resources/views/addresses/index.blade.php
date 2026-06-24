<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineStore - Meus Endereços</title>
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
                <a href="{{ route('orders.index') }}" class="text-[10px] font-black uppercase tracking-widest hover:text-gray-400 transition">Pedidos</a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-[10px] font-black uppercase tracking-widest hover:text-gray-400 transition">Sair</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container mx-auto p-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-black uppercase tracking-tight">Meus Endereços</h1>
            <a href="{{ route('addresses.create') }}" class="bg-yellow-400 text-black text-[10px] font-black uppercase tracking-widest py-3 px-6 hover:bg-yellow-300 transition">
                + Novo Endereço
            </a>
        </div>

        @if($addresses->isEmpty())
            <p class="text-gray-500 uppercase text-[10px] tracking-widest">Nenhum endereço cadastrado.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($addresses as $address)
                <div class="border border-gray-800 p-6 hover:border-yellow-400 transition">
                    <p class="font-black uppercase text-sm mb-1">{{ $address->street }}, {{ $address->number }}</p>
                    @if($address->complement)
                        <p class="text-gray-500 text-sm">{{ $address->complement }}</p>
                    @endif
                    <p class="text-gray-400 text-sm">{{ $address->city }} - {{ $address->state }}</p>
                    <p class="text-gray-500 text-[10px] uppercase tracking-widest mt-1">CEP: {{ $address->zip_code }}</p>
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