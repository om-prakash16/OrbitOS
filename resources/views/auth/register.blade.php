<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SaaS Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-50 font-['Inter']">
    <div class="min-h-screen flex items-center justify-center p-6">
        <div class="w-full max-w-lg">
            <div class="bg-white rounded-2xl shadow-xl p-8 border border-slate-100">
                <div class="text-center mb-8">
                    <div class="w-12 h-12 bg-indigo-600 rounded-xl mx-auto flex items-center justify-center text-white font-bold text-xl mb-4">S</div>
                    <h1 class="text-2xl font-bold text-slate-900">Create your account</h1>
                    <p class="text-slate-500 mt-2">Join 10,000+ businesses growing with us</p>
                </div>

                <form action="{{ route('register') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Company Name</label>
                        <input type="text" name="company_name" required class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 outline-none transition-all" placeholder="Acme Inc">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Full Name</label>
                            <input type="text" name="name" required class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 outline-none transition-all" placeholder="John Doe">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                            <input type="email" name="email" required class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 outline-none transition-all" placeholder="john@acme.com">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                        <input type="password" name="password" required class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 outline-none transition-all" placeholder="••••••••">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Confirm Password</label>
                        <input type="password" name="password_confirmation" required class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 outline-none transition-all" placeholder="••••••••">
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-xl shadow-lg shadow-indigo-200 transition-all mt-4">
                        Create Account
                    </button>
                </form>

                <p class="text-center text-slate-500 mt-6 text-sm">
                    Already have an account? <a href="{{ route('login') }}" class="font-bold text-indigo-600 hover:text-indigo-700">Sign in</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
