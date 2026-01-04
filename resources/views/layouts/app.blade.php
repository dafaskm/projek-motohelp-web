<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoHelp</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="bg-gray-100 flex justify-center min-h-screen">
    
    <div class="w-full max-w-[480px] bg-white shadow-2xl min-h-screen relative flex flex-col">
        
        <header class="p-4 bg-white sticky top-0 z-10 shadow-sm flex items-center justify-between">
            <h1 class="text-xl font-bold tracking-tight">MotoHelp</h1>
            @auth
                <div class="text-xs text-right">
                    <span class="block font-bold">{{ Auth::user()->name }}</span>
                    <span class="text-gray-500 capitalize">{{ Auth::user()->role }}</span>
                </div>
            @endauth
        </header>

        <main class="flex-1 p-4 pb-24 overflow-y-auto">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 text-sm">
                    <ul class="list-disc pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            @yield('content')
        </main>

        @auth
        <nav class="bg-black text-white p-3 fixed bottom-0 w-full max-w-[480px] flex justify-around items-center rounded-t-xl z-20">
            <a href="{{ Auth::user()->role == 'montir' ? route('montir.dashboard') : route('customer.home') }}" class="flex flex-col items-center">
                <span class="text-xl">🏠</span>
                <span class="text-[10px] mt-1">Home</span>
            </a>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex flex-col items-center opacity-70 hover:opacity-100">
                    <span class="text-xl">🚪</span>
                    <span class="text-[10px] mt-1">Keluar</span>
                </button>
            </form>
        </nav>
        @endauth
    </div>
</body>
</html>