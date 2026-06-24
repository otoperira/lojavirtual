<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineStore - Criar Conta</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#050a12] text-gray-100 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md">
        <a href="/" class="block text-center text-3xl font-black tracking-tighter uppercase italic mb-8">
            Cine<span class="text-yellow-400">Store</span>
        </a>

        <div class="bg-gray-900 border border-gray-800 p-8">
            <h2 class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-6">Criar Conta</h2>

            @if($errors->any())
                <div class="bg-red-900 border border-red-700 text-red-300 text-[10px] uppercase tracking-widest p-3 mb-6">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[10px] uppercase tracking-widest text-gray-500 mb-2">Nome</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full bg-black border border-gray-800 text-white px-4 py-3 text-sm focus:outline-none focus:border-yellow-400">
                </div>
                <div>
                    <label class="block text-[10px] uppercase tracking-widest text-gray-500 mb-2">E-mail</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full bg-black border border-gray-800 text-white px-4 py-3 text-sm focus:outline-none focus:border-yellow-400">
                </div>
                <div>
                    <label class="block text-[10px] uppercase tracking-widest text-gray-500 mb-2">Senha</label>
                    <input type="password" name="password" required
                        class="w-full bg-black border border-gray-800 text-white px-4 py-3 text-sm focus:outline-none focus:border-yellow-400">
                </div>
                <div>
                    <label class="block text-[10px] uppercase tracking-widest text-gray-500 mb-2">Confirmar Senha</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full bg-black border border-gray-800 text-white px-4 py-3 text-sm focus:outline-none focus:border-yellow-400">
                </div>
                <button type="submit"
                    class="w-full bg-yellow-400 text-black text-[10px] font-black uppercase tracking-widest py-3 hover:bg-yellow-300 transition mt-2">
                    Criar Conta
                </button>
            </form>

            <p class="text-center text-[10px] text-gray-600 uppercase tracking-widest mt-6">
                Já tem conta? 
                <a href="{{ route('login') }}" class="text-yellow-400 hover:underline">Entrar</a>
            </p>
        </div>
    </div>

</body>
</html>