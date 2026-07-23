@extends('layouts.admin')

@section('title', 'Overview')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- Total Products -->
        <div class="bg-white border-4 border-black p-6 hover:shadow-[8px_8px_0_0_#000] transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold uppercase tracking-widest text-gray-500 font-mono">Total Products</h3>
                <div class="p-2 bg-black text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
            </div>
            <p class="text-5xl font-extrabold brand-font text-black">{{ $totalProducts }}</p>
            <div class="mt-4 pt-4 border-t-2 border-gray-100">
                <a href="{{ route('admin.products.index') }}" class="text-xs font-bold uppercase tracking-widest text-black hover:underline flex items-center">
                    Manage Products <span class="ml-2">&rarr;</span>
                </a>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white border-4 border-black p-6 hover:shadow-[8px_8px_0_0_#000] transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold uppercase tracking-widest text-gray-500 font-mono">Total Revenue</h3>
                <div class="p-2 bg-black text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <p class="text-4xl font-extrabold brand-font text-green-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <div class="mt-4 pt-4 border-t-2 border-gray-100">
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold uppercase tracking-widest text-black hover:underline flex items-center">
                    View Transactions <span class="ml-2">&rarr;</span>
                </a>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="bg-white border-4 border-black p-6 hover:shadow-[8px_8px_0_0_#000] transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold uppercase tracking-widest text-gray-500 font-mono">Total Orders</h3>
                <div class="p-2 bg-black text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
            </div>
            <p class="text-5xl font-extrabold brand-font text-black">{{ $totalOrders }}</p>
            <div class="mt-4 pt-4 border-t-2 border-gray-100">
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold uppercase tracking-widest text-black hover:underline flex items-center">
                    View Orders <span class="ml-2">&rarr;</span>
                </a>
            </div>
        </div>

        <!-- Low Stock -->
        <div class="bg-black border-4 border-black p-6 text-white hover:translate-y-[-4px] transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold uppercase tracking-widest text-gray-400 font-mono">Low Stock Items</h3>
                <div class="p-2 bg-white text-black">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
            </div>
            <p class="text-5xl font-extrabold brand-font text-red-500">{{ $lowStockProducts }}</p>
            <div class="mt-4 pt-4 border-t-2 border-gray-800">
                 <a href="{{ route('admin.products.index') }}" class="text-xs font-bold uppercase tracking-widest text-white hover:underline flex items-center">
                    Restock Now <span class="ml-2">&rarr;</span>
                </a>
            </div>
        </div>
    </div>
    
    <div class="mt-12">
        <div class="bg-white border-4 border-black p-8">
            <h2 class="text-2xl font-bold uppercase brand-font mb-6">Quick Actions</h2>
            <div class="flex gap-4">
                <a href="{{ route('admin.products.create') }}" class="px-6 py-3 bg-black text-white text-sm font-bold uppercase tracking-widest hover:bg-white hover:text-black border-2 border-black transition-colors">
                    + Add New Product
                </a>
                <a href="{{ route('admin.categories.create') }}" class="px-6 py-3 bg-white text-black text-sm font-bold uppercase tracking-widest hover:bg-black hover:text-white border-2 border-black transition-colors">
                    + Add Category
                </a>
            </div>
        </div>
    </div>
@endsection
