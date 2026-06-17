<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passaporte.io</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-base-200 min-h-screen flex flex-col antialiased">
    
    <div class="navbar bg-base-100 border-b border-base-300 shadow-sm px-4 lg:px-12 sticky top-0 z-50 backdrop-blur bg-opacity-90">
        <div class="flex-1">
            <a href="{{ route('home') }}" class="text-xl font-black tracking-tight text-primary transition hover:opacity-80">
                Passaporte<span class="text-secondary">.io</span>
            </a>
        </div>
        
        <div class="flex-none flex items-center gap-6">
            @auth
                <nav class="flex items-center">
                    @if(auth()->user()->role === 'Organizador')
                        <a href="{{ route('admin.events.index') }}" class="btn btn-ghost btn-sm font-semibold tracking-wide">Painel do Organizador</a>
                    @else
                        <a href="{{ route('tickets.index') }}" class="btn btn-ghost btn-sm font-semibold tracking-wide">Meus Ingressos</a>
                    @endif
                </nav>

                <div class="w-px h-6 bg-base-300 hidden sm:block"></div>

                <div class="flex items-center gap-2 text-sm">
                    <span class="font-bold text-base-content">{{ auth()->user()->name }}</span>
                    <span class="badge badge-neutral font-medium text-xs opacity-80 px-2 py-2">{{ auth()->user()->role }}</span>
                </div>

                <div class="w-px h-6 bg-base-300 hidden sm:block"></div>

                <form action="{{ route('logout') }}" method="POST" class="flex items-center">
                    @csrf
                    <button type="submit" class="btn btn-error btn-sm btn-outline font-semibold">Sair</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm font-bold">Cadastrar-se</a>
            @endauth
        </div>
    </div>

    <main class="flex-grow container mx-auto max-w-7xl p-4 sm:p-6 lg:p-8">
        @if(session('success'))
            <div class="alert alert-success shadow-md mb-6 border border-success/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span class="font-medium text-sm">{{ session('success') }}</span>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-error shadow-md mb-6 border border-error/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span class="font-medium text-sm">{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>