<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineStore - Finalizar Compra</title>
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

    <main class="container mx-auto p-8 max-w-2xl">
        <a href="{{ route('cart.index') }}" class="text-[10px] text-gray-500 uppercase tracking-widest hover:text-yellow-400 mb-8 inline-block">← Voltar ao carrinho</a>
        <h1 class="text-3xl font-black uppercase tracking-tight mb-8">Finalizar Compra</h1>

        <form action="{{ route('orders.store') }}" method="POST" class="space-y-8">
            @csrf

            <div>
                <h2 class="text-[10px] uppercase tracking-widest text-gray-500 mb-4">Selecione o Endereço de Entrega</h2>
                @forelse($addresses as $address)
                <label class="flex items-center gap-4 border border-gray-800 p-4 mb-3 cursor-pointer hover:border-yellow-400 transition">
                    <input type="radio" name="address_id" value="{{ $address->id }}" required class="accent-yellow-400">
                    <span class="text-sm">
                        <span class="font-black uppercase">{{ $address->street }}, {{ $address->number }}</span>
                        @if($address->complement) — {{ $address->complement }}@endif
                        <br>
                        <span class="text-gray-500 text-[10px]">{{ $address->city }}/{{ $address->state }} — CEP {{ $address->zip_code }}</span>
                    </span>
                </label>
                @empty
                <p class="text-gray-500 text-[10px] uppercase tracking-widest mb-4">Nenhum endereço cadastrado.</p>
                <a href="{{ route('addresses.create') }}" class="text-yellow-400 text-[10px] uppercase tracking-widest hover:underline">+ Cadastrar endereço</a>
                @endforelse
            </div>

            <div class="border border-gray-800 p-6">
                <h2 class="text-[10px] uppercase tracking-widest text-gray-500 mb-4">Resumo do Pedido</h2>
                @foreach($cart->items as $item)
                <div class="flex justify-between text-sm mb-2">
                    <span class="font-black uppercase">{{ $item->product->name }} <span class="text-gray-500">x{{ $item->quantity }}</span></span>
                    <span class="text-yellow-400 font-black">R$ {{ number_format($item->product->price * $item->quantity, 2, ',', '.') }}</span>
                </div>
                @endforeach
                <div class="border-t border-gray-800 mt-4 pt-4 flex justify-between">
                    <span class="text-[10px] uppercase tracking-widest text-gray-500">Total</span>
                    <span class="font-black text-yellow-400 text-xl">R$ {{ number_format($cart->items->sum(fn($i) => $i->product->price * $i->quantity), 2, ',', '.') }}</span>
                </div>
            </div>

            <button type="submit" class="w-full bg-yellow-400 text-black text-[10px] font-black uppercase tracking-widest py-4 hover:bg-yellow-300 transition">
                Confirmar Pedido →
            </button>
        </form>
    </main>

    <footer class="mt-20 border-t border-gray-900 p-12 text-center">
        <p class="text-[9px] uppercase tracking-[0.4em] text-gray-700 font-black">CineStore / Premium DVD Collection</p>
    </footer>
</body>
</html>