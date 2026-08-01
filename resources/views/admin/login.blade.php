<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center">
    <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-xl">
        <h1 class="text-2xl font-semibold text-slate-900">Admin Login</h1>
        <p class="mt-2 text-sm text-slate-600">Use the admin credentials below to access the dashboard.</p>

        @if($errors->any())
            <div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/admin/login') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                <input type="email" name="email" value="admin@ruralagronet.org" class="w-full rounded-xl border border-slate-300 px-4 py-3" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Password</label>
                <input type="password" name="password" value="Admin123!" class="w-full rounded-xl border border-slate-300 px-4 py-3" required>
            </div>
            <button type="submit" class="w-full rounded-xl bg-emerald-700 px-4 py-3 font-semibold text-white">Login</button>
        </form>
    </div>
</body>
</html>
