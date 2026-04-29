@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Dashboard Overview</h1>
            <p class="text-slate-500 mt-1">Welcome back, here's what's happening with your projects today.</p>
        </div>
        <div class="flex space-x-3">
            <button class="bg-white border border-slate-200 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-slate-50 transition-colors">Generate Report</button>
            <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-indigo-700 shadow-md transition-colors">+ New Project</button>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Total Users</p>
            <p class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['users_count'] }}</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-sm font-medium text-slate-500 uppercase tracking-wider text-green-600">Completed</p>
            <p class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['tasks_completed'] }}</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-sm font-medium text-slate-500 uppercase tracking-wider text-amber-600">Pending</p>
            <p class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['tasks_pending'] }}</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-sm font-medium text-slate-500 uppercase tracking-wider text-indigo-600">In Progress</p>
            <p class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['tasks_in_progress'] }}</p>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <h2 class="font-bold text-slate-800 mb-4">Task Distribution</h2>
            <div class="h-64">
                <canvas id="taskChart"></canvas>
            </div>
        </div>

        <!-- Recent Activity (Moved here) -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <h2 class="font-bold text-slate-800">Recent Tasks</h2>
            </div>
            <div class="divide-y divide-slate-100 flex-1 overflow-y-auto">
            @forelse($recent_tasks ?? [] as $task)
            <div class="px-6 py-4 flex items-center hover:bg-slate-50 transition-colors">
                <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold text-sm">
                    {{ substr($task->title, 0, 1) }}
                </div>
                <div class="ml-4 flex-1">
                    <p class="font-semibold text-slate-900">{{ $task->title }}</p>
                    <p class="text-xs text-slate-500 uppercase tracking-tighter">Due {{ $task->due_at ? $task->due_at->diffForHumans() : 'No date' }}</p>
                </div>
                <div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $task->status === 'done' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                        {{ ucfirst($task->status) }}
                    </span>
                </div>
            </div>
            @empty
            <div class="p-12 text-center">
                <p class="text-slate-400">No recent activity found.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('taskChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'Pending', 'In Progress'],
            datasets: [{
                data: [
                    {{ $stats['tasks_completed'] }}, 
                    {{ $stats['tasks_pending'] }}, 
                    {{ $stats['tasks_in_progress'] }}
                ],
                backgroundColor: ['#10b981', '#f59e0b', '#6366f1'],
                borderWidth: 0,
                cutout: '70%'
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
@endpush
