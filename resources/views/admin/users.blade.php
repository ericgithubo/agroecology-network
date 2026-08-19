@extends('layouts.admin')

@section('title', 'Users')

@section('page-title', 'Users')

@section('content')
<div class="max-w-6xl mx-auto">
    @if(session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-green-700">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">{{ session('error') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-md p-6 mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Users</h2>
            <p class="text-slate-500 mt-1">Account management</p>
        </div>
        <form method="POST" action="{{ route('admin.users.store') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4 items-center">
            @csrf
            <input name="name" placeholder="Name" class="border border-slate-200 rounded-lg px-3 py-2" required>
            <input type="email" name="email" placeholder="Email" class="border border-slate-200 rounded-lg px-3 py-2" required>
            <input type="password" name="password" placeholder="Password" class="border border-slate-200 rounded-lg px-3 py-2" required>
            <button type="submit" class="bg-green-700 hover:bg-green-800 text-white px-5 py-3 rounded-lg">Add User</button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="min-w-full text-left">
            <thead class="bg-slate-100">
                <tr>
                    <th class="px-6 py-4 font-semibold text-slate-700">Name</th>
                    <th class="px-6 py-4 font-semibold text-slate-700">Email</th>
                    <th class="px-6 py-4 font-semibold text-slate-700">Role</th>
                    <th class="px-6 py-4 font-semibold text-slate-700">Status</th>
                    <th class="px-6 py-4 font-semibold text-slate-700">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="border-t border-slate-200">
                        <td class="px-6 py-4 text-slate-800">{{ $user->name }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $user->email }}</td>
                        <td class="px-6 py-4 text-slate-600">Administrator</td>
                        <td class="px-6 py-4">
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-semibold">Active</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-3 text-sm">
                                <details>
                                    <summary class="cursor-pointer text-slate-600 hover:text-slate-900">Edit</summary>
                                    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="absolute z-10 mt-2 w-72 rounded-lg border bg-white p-4 shadow-lg">
                                        @csrf
                                        @method('PUT')
                                        <input name="name" value="{{ $user->name }}" class="mb-2 w-full rounded border px-2 py-1" required>
                                        <input type="email" name="email" value="{{ $user->email }}" class="mb-2 w-full rounded border px-2 py-1" required>
                                        <input type="password" name="password" placeholder="New password (optional)" class="mb-2 w-full rounded border px-2 py-1">
                                        <button class="rounded bg-green-700 px-3 py-2 text-white">Save</button>
                                    </form>
                                </details>
                                @if(!$user->is(auth()->user()))
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:underline">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
