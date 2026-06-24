<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineStore - Pedido #{{ $order->id }}</title>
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

    <main class="container mx-auto p-8 max-w-2xl">
        <a href="{{ route('orders.index') }}" class="text-[10px] text-gray-500 uppercase tracking-widest hover:text-yellow-400 mb-8 inline-block">← Voltar aos pedidos</a>

        <div class="flex justify-between items-start mb-8">
            <h1 class="text-3xl font-black uppercase tracking-tight">Pedido #{{ $order->id }}</h1>
            <span class="text-[10px] uppercase tracking-widest px-3 py-1 border {{ $order->status == 'confirmed' ? 'border-green-400 text-green-400' : 'border-yellow-400 text-yellow-400' }}">
                {{ $order->status == 'confirmed' ? 'Confirmado' : 'Pendente' }}
            </span>
        </div>

        <p class="text-[10px] uppercase tracking-widest text-gray-500 mb-8">{{ $order->created_at->format('d/m/Y \à\s H:i') }}</p>

        <div class="border border-gray-800 p-6 mb-6">
            <h2 class="text-[10px] uppercase tracking-widest text-gray-500 mb-4">Itens do Pedido</h2>
            @foreach($order->items as $item)
            <div class="flex justify-between text-sm mb-3">
                <span class="font-black uppercase">{{ $item->product->name }} <span class="text-gray-500">x{{ $item->quantity }}</span></span>
                <span class="text-yellow-400 font-black">R$ {{ number_format($item->price * $item->quantity, 2, ',', '.') }}</span>
            </div>
            @endforeach
            <div class="border-t border-gray-800 mt-4 pt-4 flex justify-between">
                <span class="text-[10px] uppercase tracking-widest text-gray-500">Total</span>
                <span class="font-black text-yellow-400 text-xl">R$ {{ number_format($order->total, 2, ',', '.') }}</span>
            </div>
        </div>

        @if($order->address)
        <div class="border border-gray-800 p-6 mb-6">
            <h2 class="text-[10px] uppercase tracking-widest text-gray-500 mb-4">Endereço de Entrega</h2>
            <p class="font-black uppercase text-sm">{{ $order->address->street }}, {{ $order->address->number }}</p>
            @if($order->address->complement)
                <p class="text-gray-500 text-sm">{{ $order->address->complement }}</p>
            @endif
            <p class="text-gray-400 text-sm">{{ $order->address->city }} - {{ $order->address->state }}</p>
            <p class="text-gray-400 text-sm">CEP: {{ $order->address->zip_code }}</p>
        </div>
        @endif

        @if($order->payment)
        <div class="border border-gray-800 p-6 mb-6">
            <h2 class="text-[10px] uppercase tracking-widest text-gray-500 mb-4">Pagamento</h2>
            <p class="font-black uppercase text-sm">{{ ucfirst($order->payment->method) }}</p>
            <p class="text-[10px] uppercase tracking-widest {{ $order->payment->status == 'confirmed' ? 'text-green-400' : 'text-yellow-400' }} mt-1">
                {{ $order->payment->status == 'confirmed' ? 'Confirmado' : 'Pendente' }}
            </p>
        </div>
        @endif

        <a href="/" class="block text-center w-full bg-yellow-400 text-black text-[10px] font-black uppercase tracking-widest py-4 hover:bg-yellow-300 transition">
            Continuar Comprando →
        </a>
    </main>

    <footer class="mt-20 border-t border-gray-900 p-12 text-center">
        <p class="text-[9px] uppercase tracking-[0.4em] text-gray-700 font-black">CineStore / Premium DVD Collection</p>
    </footer>
</body>
</html>