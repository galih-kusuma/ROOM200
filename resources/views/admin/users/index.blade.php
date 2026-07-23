@extends('layouts.admin')

@section('title', 'Manage Users')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="bg-white border-2 border-black p-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-extrabold text-black uppercase tracking-tighter brand-font">Registered Users</h2>
            <span class="text-sm font-mono text-gray-600">Total: {{ $users->count() }} users</span>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border-2 border-green-600 text-green-800 px-4 py-3 mb-6 font-mono text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full border-2 border-black">
                <thead>
                    <tr class="bg-black text-white">
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider border-r border-white">ID</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider border-r border-white">Name</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider border-r border-white">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider border-r border-white">Role</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Registered At</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y-2 divide-black">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap border-r border-gray-200">
                                <div class="text-sm font-bold font-mono text-black">{{ $user->id }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap border-r border-gray-200">
                                <div class="text-sm font-bold text-black">{{ $user->name }}</div>
                            </td>
                            <td class="px-6 py-4 border-r border-gray-200">
                                <div class="text-sm text-gray-900 font-mono">{{ $user->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap border-r border-gray-200">
                                @if($user->role === 'admin')
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold uppercase bg-red-600 text-white border border-black">
                                        Admin
                                    </span>
                                @else
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold uppercase bg-gray-200 text-black border border-black">
                                        User
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono">
                                {{ $user->created_at->format('d M Y, H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500 font-mono">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
