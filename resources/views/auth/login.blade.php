<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | StayNest</title>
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

        <a href="/register"
           class="text-green-700 font-medium hover:underline">
            Register
        </a>
    </div>
</nav>

<!-- LOGIN FORM -->
<div class="max-w-md mx-auto mt-20 bg-white p-10 rounded-2xl shadow-xl border border-green-100 animate-fade-up">

    <h2 class="text-3xl font-semibold mb-2 text-center text-green-900">
        Welcome back
    </h2>

    <p class="text-center text-green-700 text-sm mb-8">
        Sign in to continue to StayNest
    </p>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <input type="email" name="email" placeholder="Email address"
               class="w-full border border-green-200 px-4 py-2.5 rounded-lg
               focus:outline-none focus:ring-2 focus:ring-green-400" required>

        <input type="password" name="password" placeholder="Password"
               class="w-full border border-green-200 px-4 py-2.5 rounded-lg
               focus:outline-none focus:ring-2 focus:ring-green-400" required>

        <div class="flex items-center justify-between text-sm text-green-700">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="remember"
                       class="accent-green-600">
                Remember me
            </label>
        </div>

        <button type="submit"
            class="w-full bg-green-600 text-white py-2.5 rounded-lg
            hover:bg-green-700 transition font-medium">
            Sign in
        </button>
    </form>

    <p class="text-center text-sm text-green-700 mt-6">
        Don’t have an account?
        <a href="/register" class="font-medium text-green-800 hover:underline">
            Create account
        </a>
    </p>

</div>

</body>
</html>
