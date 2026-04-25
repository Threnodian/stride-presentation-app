<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Stride</title>
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-[#f6f8fa] flex flex-col items-center pt-12">
    
    <div class="mb-6">
        <img src="{{ asset('images/logo.png') }}" alt="Stride Logo" class="h-16 w-auto object-contain drop-shadow-md">
    </div>

    <h2 class="text-2xl font-light text-gray-900 mb-6">Sign in to <span class="font-bold">Stride.</span></h2>

    <div class="w-full max-w-[340px]">
        <div class="bg-white border border-gray-300 rounded-lg p-5 shadow-sm">
            <form action="/login" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Username or email address</label>
                    <input type="email" name="email" class="w-full border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                </div>

                <div class="mb-4">
                    <div class="flex justify-between items-center mb-2">
                        <label class="text-sm font-medium text-gray-700">Password</label>
                    </div>
                    <input type="password" name="password" class="w-full border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                </div>

                <button type="submit" class="w-full bg-[#2da44e] hover:bg-[#2c974b] text-white font-semibold py-1.5 rounded-md text-sm shadow-sm transition">
                    Sign in
                </button>
            </form>
        </div>

        @if(session('error'))
            <div class="mt-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md text-sm">
                {{ session('error') }}
            </div>
        @endif
        
    </div>

</body>
</html>