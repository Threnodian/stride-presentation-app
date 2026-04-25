<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stride - Presentation App</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#f6f8fa] text-[#24292f] antialiased min-h-screen">

    <nav class="bg-white border-b border-gray-200 py-3 sticky top-0 z-40">
        <div class="max-w-5xl mx-auto px-4 flex justify-between items-center">
            <a href="{{ route('master.index') }}" class="flex items-center gap-2 group">
                <img src="{{ asset('images/logo.png') }}" alt="Stride Logo" class="h-8 w-auto object-contain">
                <span class="font-bold tracking-tight text-lg hidden sm:block">Stride.</span>
            </a>
            
            @if(Session::has('api_token'))
                <div class="flex items-center gap-4">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ Session::get('user_email') }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="text-xs font-bold text-gray-600 hover:text-red-600 border border-gray-200 px-3 py-1.5 rounded-md hover:bg-gray-50 transition">
                            Logout
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 py-8">
        @yield('content')
    </main>

    <div class="fixed bottom-6 right-6 z-50 pointer-events-none flex flex-col gap-2">
        @if(session('success'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition class="bg-gray-900 text-white px-4 py-2.5 rounded-lg shadow-xl flex items-center gap-3 text-sm font-medium pointer-events-auto border border-gray-700">
                <i class="fa-solid fa-check-circle text-emerald-400"></i>
                <p>{{ session('success') }}</p>
            </div>
        @endif
    </div>

</body>
</html>