<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Panel' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .gradient-green { background: linear-gradient(135deg, #27ae60, #1e8449); }
        .card { @apply bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition; }
        .btn-green { @apply bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg; }
    </style>
</head>

<body class="bg-green-50 min-h-screen">

    <!-- NAVBAR -->
    <nav class="gradient-green text-white shadow-lg p-4">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">🌿 Admin Sayur Segar</h1>

            <div class="flex gap-6">
                <a href="/admin/dashboard" class="hover:text-yellow-200">Dashboard</a>
                <a href="/admin/produk" class="hover:text-yellow-200">Produk</a>
                <a href="/admin/order" class="hover:text-yellow-200">Order</a>
                <a href="/admin/logout" class="hover:text-yellow-200">Logout</a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-6">
        @yield('content')
    </main>

    <footer class="text-center py-5 text-gray-500">
        © {{ date('Y') }} Toko Sayur Segar — Admin Panel
    </footer>

</body>
</html>

