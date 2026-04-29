<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tenants - Super Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-900 font-['Inter'] text-slate-300">
    <div class="flex min-h-screen">
        <!-- Sidebar (Shared with Dashboard) -->
        <div class="w-64 bg-slate-950 border-r border-slate-800 p-6 flex flex-col">
            <div class="text-white font-bold text-2xl mb-8 flex items-center">
                <span class="w-8 h-8 bg-rose-600 rounded-lg mr-3 flex items-center justify-center text-sm">SA</span>
                SuperAdmin
            </div>
            <nav class="space-y-2 flex-1">
                <a href="/admin/dashboard" class="block px-4 py-2 rounded-lg hover:bg-slate-800 transition-colors">Dashboard</a>
                <a href="/admin/tenants" class="block px-4 py-2 rounded-lg bg-slate-800 text-white font-semibold">Manage Tenants</a>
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
            <header class="mb-10 flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-white">Registered Tenants</h1>
                    <p class="text-slate-500">View and manage all company instances across the platform.</p>
                </div>
                <button class="px-6 py-3 bg-rose-600 text-white font-bold rounded-xl hover:bg-rose-700 transition-all shadow-lg shadow-rose-900/20">
                    + Manual Tenant
                </button>
            </header>

            <div class="bg-slate-950 rounded-3xl border border-slate-800 overflow-hidden shadow-2xl">
                <table class="w-full text-left">
                    <thead class="bg-slate-900/50 border-b border-slate-800">
                        <tr>
                            <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-500">Company</th>
                            <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-500">Subdomain</th>
                            <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-500">Status</th>
                            <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-500">Created At</th>
                            <th class="px-8 py-5 text-xs font-bold uppercase tracking-wider text-slate-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($tenants as $tenant)
                        <tr class="hover:bg-slate-900/30 transition-colors">
                            <td class="px-8 py-5">
                                <div class="font-bold text-white">{{ $tenant->name }}</div>
                            </td>
                            <td class="px-8 py-5">
                                <code class="text-indigo-400 font-mono text-sm">{{ $tenant->slug }}.localhost</code>
                            </td>
                            <td class="px-8 py-5">
                                <span class="px-3 py-1 bg-emerald-500/10 text-emerald-500 text-xs font-bold rounded-full uppercase">
                                    {{ $tenant->status ?? 'Active' }}
                                </span>
                            </td>
                            <td class="px-8 py-5 text-slate-500 text-sm">
                                {{ $tenant->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex gap-3">
                                    <button class="text-slate-400 hover:text-white transition-colors">Edit</button>
                                    <button class="text-rose-500 hover:text-rose-400 transition-colors">Suspend</button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-8 py-10 text-center text-slate-500">
                                No tenants registered yet.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="px-8 py-5 bg-slate-900/20 border-t border-slate-800">
                    {{ $tenants->links() }}
                </div>
            </div>
        </main>
    </div>
</body>
</html>
