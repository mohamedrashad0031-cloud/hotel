<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register | StayNest</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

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

<body class="bg-[#e6f4ea] text-green-900">

<!-- NAVBAR -->
<nav class="bg-[#f0fff4] border-b border-green-200">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-green-700">StayNest</h1>

        <a href="/login"
           class="text-green-700 font-medium hover:underline">
            Login
        </a>
    </div>
</nav>

<!-- REGISTER FORM -->
<div class="max-w-lg mx-auto mt-20 bg-white p-10 rounded-2xl shadow-xl border border-green-100 animate-fade-up">

    <h2 class="text-3xl font-semibold mb-2 text-center text-green-900">
        Create your account
    </h2>

    <p class="text-center text-green-700 text-sm mb-8">
        Start managing your hotel operations with StayNest
    </p>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <input type="text" name="name" placeholder="Full name"
               class="w-full border border-green-200 px-4 py-2.5 rounded-lg
               focus:outline-none focus:ring-2 focus:ring-green-400" required>

        <input type="email" name="email" placeholder="Email address"
               class="w-full border border-green-200 px-4 py-2.5 rounded-lg
               focus:outline-none focus:ring-2 focus:ring-green-400" required>

        <input type="text" name="phone" placeholder="Phone number"
               class="w-full border border-green-200 px-4 py-2.5 rounded-lg
               focus:outline-none focus:ring-2 focus:ring-green-400" required>

        <input type="text" name="nic" placeholder="NIC number"
               class="w-full border border-green-200 px-4 py-2.5 rounded-lg
               focus:outline-none focus:ring-2 focus:ring-green-400" required>

        <input type="text" name="address" placeholder="Address"
               class="w-full border border-green-200 px-4 py-2.5 rounded-lg
               focus:outline-none focus:ring-2 focus:ring-green-400" required>

        <input type="password" name="password" placeholder="Password"
               class="w-full border border-green-200 px-4 py-2.5 rounded-lg
               focus:outline-none focus:ring-2 focus:ring-green-400" required>

        <input type="password" name="password_confirmation" placeholder="Confirm password"
               class="w-full border border-green-200 px-4 py-2.5 rounded-lg
               focus:outline-none focus:ring-2 focus:ring-green-400" required>

        <button type="submit"
            class="w-full bg-green-600 text-white py-2.5 rounded-lg
            hover:bg-green-700 transition font-medium">
            Create account
        </button>
    </form>

    <p class="text-center text-sm text-green-700 mt-6">
        Already have an account?
        <a href="/login" class="font-medium text-green-800 hover:underline">
            Login
        </a>
    </p>

</div>

</body>
</html>
