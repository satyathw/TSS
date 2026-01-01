<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Toko Sayur Segar' }}</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .gradient-green {
            background: linear-gradient(to right, #cc2ec1ff, #27ae60);
        }
        .card {
            @apply bg-white rounded-xl shadow-md hover:shadow-xl transition p-5;
        }
        .btn-green {
            @apply bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg;
        }
    </style>
</head>

<body class="bg-green-50">

    <!-- NAVBAR -->
    <nav class="gradient-green text-white shadow-lg p-4">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="/" class="text-2xl font-bold">🥬 Toko Sayur Segar</a>

            <div class="flex gap-6 text-lg">
                <a href="/" class="hover:text-yellow-200">Home</a>
                <a href="/keranjang" class="hover:text-yellow-200">Keranjang</a>
                <a href="/order" class="hover:text-yellow-200">Pesanan</a>

                @if(session('customer'))
                    <a href="/logout" class="hover:text-yellow-200">Logout</a>
                @else
                    <a href="{{ url('/login') }}">Login</a>

<a href="{{ url('/register') }}">Daftar</a>


                @endif
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-6">
        @yield('content')
    </main>
</body>
</html>
