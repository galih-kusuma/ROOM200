@extends('layouts.admin')

@section('title', 'Manage Products')

@section('content')
<div class="flex flex-col">
    <div class="flex justify-between items-center py-4 mb-6">
        <h1 class="text-3xl font-extrabold text-black uppercase tracking-tighter brand-font">Product List</h1>
        <a href="{{ route('admin.products.create') }}" class="px-6 py-3 bg-black text-white text-sm font-bold uppercase tracking-widest hover:bg-white hover:text-black border-2 border-black transition-colors shadow-[4px_4px_0_0_#000] hover:shadow-none hover:translate-x-[2px] hover:translate-y-[2px]">
            + Add New Product
        </a>
    </div>

    @if(session('success'))
        <div class="bg-black text-white px-6 py-4 border-l-8 border-green-500 shadow-lg mb-8 flex items-center">
             <svg class="w-6 h-6 text-green-500 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span class="font-mono text-sm uppercase tracking-widest font-bold">{{ session('success') }}</span>
        </div>
    @endif

    <div class="overflow-x-auto">
        <div class="inline-block min-w-full align-middle">
            <div class="border-2 border-black bg-white">
                <table class="min-w-full divide-y-2 divide-black">
                    <thead class="bg-gray-100">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-black uppercase tracking-widest font-mono border-b-2 border-black">Image</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-black uppercase tracking-widest font-mono border-b-2 border-black">Name</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-black uppercase tracking-widest font-mono border-b-2 border-black">Category</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-black uppercase tracking-widest font-mono border-b-2 border-black">Price</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-black uppercase tracking-widest font-mono border-b-2 border-black">Stock</th>
                            <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-black uppercase tracking-widest font-mono border-b-2 border-black">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($products as $product)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap border-b border-gray-200">
                                <div class="flex-shrink-0 h-16 w-16 border border-black p-1 bg-white">
                                    <img class="h-full w-full object-cover" src="{{ $product->image_url }}" alt="">
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap border-b border-gray-200">
                                <div class="text-sm font-bold text-black uppercase tracking-wider">{{ $product->name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap border-b border-gray-200">
                                <span class="px-2 py-1 text-xs leading-5 font-bold uppercase tracking-widest bg-black text-white">
                                    {{ $product->category->name ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono border-b border-gray-200">
                                @if($product->sale_price)
                                    <span class="text-red-600 font-bold">Rp {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                                    <span class="text-xs line-through block text-gray-400">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-black font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-black border-b border-gray-200 font-mono">
                                {{ $product->stock }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium border-b border-gray-200">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="inline-block text-black hover:text-gray-600 font-bold uppercase tracking-wider mr-4 underline decoration-2 underline-offset-2">Edit</a>
                                
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-bold uppercase tracking-wider underline decoration-2 underline-offset-2">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-6">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
