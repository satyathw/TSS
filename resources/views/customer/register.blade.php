<!DOCTYPE html>
<html>
<head>
    <title>Daftar Akun Customer</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-green-50 flex justify-center items-center min-h-screen">

<div class="bg-white p-8 rounded-2xl shadow-xl w-96">
    <h1 class="text-3xl font-bold text-green-700 mb-6 text-center">
        Daftar Customer 🥬
    </h1>

   <form action="{{ url('/register') }}" method="POST">
    @csrf

    <input type="text" name="nama"
           class="w-full mb-3 p-3 border rounded-lg"
           placeholder="Nama Lengkap" required>

    <input type="email" name="email"
           class="w-full mb-3 p-3 border rounded-lg"
           placeholder="Email" required>

    <input type="text" name="no_hp"
           class="w-full mb-3 p-3 border rounded-lg"
           placeholder="No HP" required>

    <textarea name="alamat"
              class="w-full mb-3 p-3 border rounded-lg"
              placeholder="Alamat Lengkap" required></textarea>

    <input type="password" name="password"
           class="w-full mb-3 p-3 border rounded-lg"
           placeholder="Password" required>

    <input type="password" name="password_confirmation"
           class="w-full mb-4 p-3 border rounded-lg"
           placeholder="Konfirmasi Password" required>

    <button class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700">
        Daftar
    </button>
</form>


    <p class="text-center mt-4 text-sm">
        Sudah punya akun?
        <a href="{{ url('/login') }}" class="text-green-600 font-semibold">Login</a>
    </p>
</div>

</body>
</html>
