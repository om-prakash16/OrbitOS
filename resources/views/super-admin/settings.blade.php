<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Settings - SaaS Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-900 font-['Inter'] text-slate-300">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-slate-950 border-r border-slate-800 p-6 flex flex-col">
            <div class="text-white font-bold text-2xl mb-8 flex items-center">
                <span class="w-8 h-8 bg-rose-600 rounded-lg mr-3 flex items-center justify-center text-sm">SA</span>
                SuperAdmin
            </div>
            <nav class="space-y-2 flex-1">
                <a href="/admin/dashboard" class="block px-4 py-2 rounded-lg hover:bg-slate-800 transition-colors">Dashboard</a>
                <a href="/admin/tenants" class="block px-4 py-2 rounded-lg hover:bg-slate-800 transition-colors">Manage Tenants</a>
                <a href="/admin/settings" class="block px-4 py-2 rounded-lg bg-slate-800 text-white font-semibold">Global Settings</a>
            </nav>
            <div class="pt-6 border-t border-slate-800">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="w-full text-left px-4 py-2 text-rose-500 hover:bg-rose-500/10 rounded-lg transition-colors">Logout</button>
                </form>
            </div>
        </div>

        <!-- Content -->
        <main class="flex-1 p-10">
            <header class="mb-10">
                <h1 class="text-3xl font-bold text-white">Global Platform Settings</h1>
                <p class="text-slate-500">Configure core platform behavior and system-wide defaults.</p>
            </header>

            <div class="max-w-4xl space-y-8">
                <!-- System Config -->
                <div class="bg-slate-950 rounded-3xl border border-slate-800 p-8 shadow-2xl">
                    <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-3 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        System Configuration
                    </h2>
                    
                    <div class="grid grid-cols-2 gap-8">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Platform Name</label>
                            <input type="text" value="Antigravity SaaS" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-white focus:border-rose-600 outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Support Email</label>
                            <input type="email" value="admin@saas.com" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-white focus:border-rose-600 outline-none transition-all">
                        </div>
                    </div>

                    <div class="mt-8 pt-8 border-t border-slate-800 flex items-center justify-between">
                        <div>
                            <p class="text-white font-bold">Maintenance Mode</p>
                            <p class="text-sm text-slate-500">Disable platform access for all tenants.</p>
                        </div>
                        <div class="w-12 h-6 bg-slate-800 rounded-full relative">
                            <div class="absolute left-1 top-1 w-4 h-4 bg-slate-600 rounded-full"></div>
                        </div>
                    </div>
                </div>

                <!-- Registration Settings -->
                <div class="bg-slate-950 rounded-3xl border border-slate-800 p-8 shadow-2xl">
                    <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-3 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                        Registration & Security
                    </h2>
                    
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-white font-bold">Allow New Registrations</p>
                                <p class="text-sm text-slate-500">Permit new companies to sign up for the platform.</p>
                            </div>
                            <div class="w-12 h-6 bg-rose-600 rounded-full relative">
                                <div class="absolute right-1 top-1 w-4 h-4 bg-white rounded-full"></div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-white font-bold">Email Verification</p>
                                <p class="text-sm text-slate-500">Require email confirmation for all new users.</p>
                            </div>
                            <div class="w-12 h-6 bg-slate-800 rounded-full relative">
                                <div class="absolute left-1 top-1 w-4 h-4 bg-slate-600 rounded-full"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button class="bg-rose-600 hover:bg-rose-700 text-white font-bold px-8 py-3 rounded-xl shadow-lg shadow-rose-900/20 transition-all">
                        Save Global Changes
                    </button>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
