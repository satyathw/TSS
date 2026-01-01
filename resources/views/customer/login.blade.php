<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-green-50 flex justify-center items-center min-h-screen">

<div class="bg-white p-8 rounded-2xl shadow-xl w-96">
    <h1 class="text-3xl font-bold text-green-700 mb-6 text-center">Login Admin 🌿</h1>

    <form action="/customer/login" method="POST">
        @csrf

        <input type="text" name="nama_penjual"
               class="w-full mb-4 p-3 border rounded-lg"
               placeholder="Nama Admin">

        <input type="password" name="password"
               class="w-full mb-4 p-3 border rounded-lg"
               placeholder="Password">

        <button class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700">
            Login
        </button>
    </form>
</div>

</body>
</html>
