<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | StayNest</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up {
            animation: fadeUp 0.8s ease forwards;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">

<!-- NAVBAR -->
<nav class="border-b bg-white">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <h1 class="text-2xl font-semibold">StayNest</h1>
        <a href="/login" class="text-gray-600 hover:text-gray-900">Login</a>
    </div>
</nav>

<!-- REGISTER FORM -->
<div class="max-w-lg mx-auto mt-16 bg-white p-8 rounded-lg shadow animate-fade-up">
    <h2 class="text-3xl font-light mb-6 text-center">Create an account</h2>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <input type="text" name="name" placeholder="Full Name"
               class="w-full border px-4 py-2 rounded focus:outline-none focus:ring" required>

        <input type="email" name="email" placeholder="Email Address"
               class="w-full border px-4 py-2 rounded focus:outline-none focus:ring" required>

        <input type="text" name="phone" placeholder="Phone Number"
               class="w-full border px-4 py-2 rounded focus:outline-none focus:ring" required>

        <input type="text" name="nic" placeholder="NIC Number"
               class="w-full border px-4 py-2 rounded focus:outline-none focus:ring" required>

        <input type="text" name="address" placeholder="Address"
               class="w-full border px-4 py-2 rounded focus:outline-none focus:ring" required>

        <input type="password" name="password" placeholder="Password"
               class="w-full border px-4 py-2 rounded focus:outline-none focus:ring" required>

        <input type="password" name="password_confirmation" placeholder="Confirm Password"
               class="w-full border px-4 py-2 rounded focus:outline-none focus:ring" required>

        <button type="submit"
                class="w-full bg-gray-800 text-white py-2 rounded hover:bg-gray-900 transition">
            Register
        </button>
    </form>

    <p class="text-center text-sm text-gray-500 mt-4">
        Already have an account?
        <a href="/login" class="text-gray-800 hover:underline">Login</a>
    </p>
</div>

</body>
</html>
