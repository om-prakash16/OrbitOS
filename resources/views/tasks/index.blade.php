@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{ open: false }">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">Task Management</h1>
        @if(auth()->user()->hasPermission('create-tasks'))
            <button @click="open = true" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-indigo-700 shadow-md transition-colors">+ Add Task</button>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-emerald-500 text-white p-4 rounded-xl shadow-lg shadow-emerald-200 flex items-center">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-rose-500 text-white p-4 rounded-xl shadow-lg shadow-rose-200">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Add Task Modal -->
    <div x-show="open" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" @click="open = false"></div>

            <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md p-8 border border-slate-100">
                <h2 class="text-xl font-bold text-slate-900 mb-6">Create New Task</h2>
                
                <form action="{{ route('tasks.store', ['tenant' => request()->query('tenant')]) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Task Title</label>
                        <input type="text" name="title" required class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 outline-none transition-all" placeholder="Enter task name...">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Assign To</label>
                        <select name="user_id" required class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 outline-none transition-all">
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</p>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Status</label>
                        <select name="status" required class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 outline-none transition-all">
                            <option value="pending">Pending</option>
                            <option value="in-progress">In Progress</option>
                            <option value="done">Done</option>
                        </select>
                    </div>

                    <div class="pt-4 flex space-x-3">
                        <button type="button" @click="open = false" class="flex-1 px-4 py-2 border border-slate-200 rounded-lg text-slate-600 font-semibold hover:bg-slate-50 transition-colors">Cancel</button>
                        <button type="submit" class="flex-1 px-4 py-2 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-colors">Create Task</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Task</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Assignee</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($tasks ?? [] as $task)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-900">{{ $task->title }}</p>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-600">
                        {{ $task->user->name ?? 'Unassigned' }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold 
                            {{ $task->status === 'done' ? 'bg-green-100 text-green-700' : ($task->status === 'in-progress' ? 'bg-indigo-100 text-indigo-700' : 'bg-amber-100 text-amber-700') }} uppercase">
                            {{ $task->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <button class="text-slate-400 hover:text-indigo-600 transition-colors">Edit</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($tasks->isEmpty())
        <div class="p-12 text-center">
            <p class="text-slate-400 italic">No tasks found in this tenant.</p>
        </div>
        @endif
    </div>
</div>
@endsection
