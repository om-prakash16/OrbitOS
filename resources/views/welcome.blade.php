<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SaaSFlow - Modern Multi-Tenant Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); }
        .gradient-text { background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    </style>
</head>
<body class="bg-white text-slate-900 selection:bg-indigo-100">
    <!-- Navigation -->
    <nav class="fixed w-full z-50 glass border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white font-bold text-xl">S</div>
                <span class="text-2xl font-extrabold tracking-tight">SaaS<span class="text-indigo-600">Flow</span></span>
            </div>
            <div class="hidden md:flex items-center gap-8 font-medium text-slate-600">
                <a href="#features" class="hover:text-indigo-600 transition-colors">Features</a>
                <a href="#pricing" class="hover:text-indigo-600 transition-colors">Pricing</a>
                <a href="/admin/login" class="hover:text-indigo-600 transition-colors">Admin Portal</a>
            </div>
            <div class="flex items-center gap-4">
                <a href="/login" class="px-5 py-2.5 font-semibold text-slate-700 hover:text-indigo-600 transition-colors">Sign In</a>
                <a href="/register" class="px-6 py-2.5 bg-indigo-600 text-white font-bold rounded-full shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition-all">Get Started</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-40 pb-20 px-6">
        <div class="max-w-7xl mx-auto text-center">
            <h1 class="text-5xl md:text-7xl font-black tracking-tight mb-8">
                The ultimate platform for <br>
                <span class="gradient-text">Hyper-Growth Teams</span>
            </h1>
            <p class="text-xl text-slate-500 max-w-2xl mx-auto mb-10 leading-relaxed">
                Streamline your workflow, manage multi-tenant environments, and scale your business with our enterprise-grade SaaS infrastructure.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="/register" class="w-full sm:w-auto px-10 py-4 bg-indigo-600 text-white font-bold rounded-2xl shadow-xl shadow-indigo-100 hover:translate-y-[-2px] transition-all text-lg">
                    Start Free Trial
                </a>
                <a href="#" class="w-full sm:w-auto px-10 py-4 bg-slate-50 text-slate-700 font-bold rounded-2xl border border-slate-200 hover:bg-white transition-all text-lg">
                    View Demo
                </a>
            </div>
            
            <!-- Dashboard Preview -->
            <div class="mt-20 relative">
                <div class="absolute inset-0 bg-indigo-600/5 blur-[120px] rounded-full"></div>
                <div class="relative bg-white p-2 rounded-[2rem] shadow-2xl border border-slate-100">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=2426" alt="Dashboard" class="rounded-[1.5rem] shadow-inner">
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-50 py-20 border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-12">
            <div class="col-span-2">
                <div class="flex items-center gap-2 mb-6">
                    <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white font-bold">S</div>
                    <span class="text-xl font-bold tracking-tight">SaaSFlow</span>
                </div>
                <p class="text-slate-500 max-w-sm">Building the future of modular SaaS architecture. Scale without boundaries, secure by design.</p>
            </div>
            <div>
                <h4 class="font-bold mb-6">Product</h4>
                <ul class="space-y-4 text-slate-500">
                    <li><a href="#" class="hover:text-indigo-600">Features</a></li>
                    <li><a href="#" class="hover:text-indigo-600">Pricing</a></li>
                    <li><a href="/register" class="hover:text-indigo-600">Registration</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold mb-6">Internal</h4>
                <ul class="space-y-4 text-slate-500">
                    <li><a href="/admin/login" class="hover:text-indigo-600">Super Admin Portal</a></li>
                    <li><a href="/login" class="hover:text-indigo-600">Find My Workspace</a></li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-6 mt-20 pt-8 border-t border-slate-200 text-center text-slate-400 text-sm">
            © 2026 SaaSFlow Inc. All rights reserved.
        </div>
    </footer>
</body>
</html>
