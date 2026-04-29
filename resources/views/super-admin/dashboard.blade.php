<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard - SaaS Platform</title>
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
                <a href="/admin/dashboard" class="block px-4 py-2 rounded-lg bg-slate-800 text-white font-semibold">Dashboard</a>
                <a href="/admin/tenants" class="block px-4 py-2 rounded-lg hover:bg-slate-800 transition-colors">Manage Tenants</a>
                <a href="/admin/settings" class="block px-4 py-2 rounded-lg hover:bg-slate-800 transition-colors">Global Settings</a>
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
                <h1 class="text-3xl font-bold text-white">Platform Overview</h1>
                <p class="text-slate-500">Monitor all instances and global growth metrics.</p>
            </header>

            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
                <div class="bg-slate-950 p-8 rounded-3xl border border-slate-800 shadow-2xl">
                    <p class="text-slate-500 uppercase text-xs font-bold tracking-widest mb-2">Total Tenants</p>
                    <p class="text-4xl font-black text-white">{{ $stats['total_tenants'] }}</p>
                    <div class="mt-4 h-1 bg-slate-800 rounded-full overflow-hidden">
                        <div class="w-2/3 h-full bg-rose-600"></div>
                    </div>
                </div>

                <div class="bg-slate-950 p-8 rounded-3xl border border-slate-800 shadow-2xl">
                    <p class="text-slate-500 uppercase text-xs font-bold tracking-widest mb-2">Total Users</p>
                    <p class="text-4xl font-black text-white">{{ $stats['total_users'] }}</p>
                    <div class="mt-4 h-1 bg-slate-800 rounded-full overflow-hidden">
                        <div class="w-1/2 h-full bg-indigo-600"></div>
                    </div>
                </div>

                <div class="bg-slate-950 p-8 rounded-3xl border border-slate-800 shadow-2xl">
                    <p class="text-slate-500 uppercase text-xs font-bold tracking-widest mb-2">Platform Tasks</p>
                    <p class="text-4xl font-black text-white">{{ $stats['total_tasks'] }}</p>
                    <div class="mt-4 h-1 bg-slate-800 rounded-full overflow-hidden">
                        <div class="w-3/4 h-full bg-emerald-600"></div>
                    </div>
                </div>
            </div>

            <div class="bg-slate-950 rounded-3xl border border-slate-800 p-8">
                <h2 class="text-xl font-bold text-white mb-6">Recent Tenant Activity</h2>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-slate-900/50 rounded-2xl border border-slate-800">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-indigo-500/20 rounded-full flex items-center justify-center text-indigo-500 mr-4 font-bold">A</div>
                            <div>
                                <p class="text-white font-bold">Acme Corp</p>
                                <p class="text-xs text-slate-500">Registered 2 hours ago</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 bg-emerald-500/10 text-emerald-500 text-xs font-bold rounded-full uppercase">Active</span>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
