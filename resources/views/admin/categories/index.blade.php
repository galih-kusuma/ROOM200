@extends('layouts.admin')

@section('title', 'Manage Categories')

@section('content')
<div class="flex flex-col">
    <div class="flex justify-between items-center py-4 mb-6">
        <div>
            <h1 class="text-3xl font-extrabold text-black uppercase tracking-tighter brand-font">Categories</h1>
            <p class="mt-1 text-sm text-gray-500 font-mono uppercase tracking-widest">Organize your products</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="px-6 py-3 bg-black text-white text-sm font-bold uppercase tracking-widest hover:bg-white hover:text-black border-2 border-black transition-colors shadow-[4px_4px_0_0_#000] hover:shadow-none hover:translate-x-[2px] hover:translate-y-[2px]">
            + Add Category
        </a>
    </div>

    <div class="overflow-x-auto">
        <div class="inline-block min-w-full align-middle">
            <div class="border-2 border-black bg-white">
                <table class="min-w-full divide-y-2 divide-black">
                    <thead class="bg-gray-100">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-black uppercase tracking-widest font-mono border-b-2 border-black">Name</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-black uppercase tracking-widest font-mono border-b-2 border-black">Slug</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-black uppercase tracking-widest font-mono border-b-2 border-black">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($categories as $category)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-black uppercase tracking-wider border-b border-gray-200">
                                {{ $category->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono border-b border-gray-200">
                                {{ $category->slug }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium border-b border-gray-200">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="inline-block text-black hover:text-gray-600 font-bold uppercase tracking-wider mr-4 underline decoration-2 underline-offset-2">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-bold uppercase tracking-wider underline decoration-2 underline-offset-2">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-gray-500 font-mono uppercase tracking-widest">
                                No categories found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-6">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
