@extends('layouts.admin')

@section('title', 'Edit Category')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-white border-2 border-black p-8">
        <h2 class="text-3xl font-extrabold text-black uppercase tracking-tighter brand-font mb-8">Edit Category</h2>

        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-8">
                <label for="name" class="block text-black text-sm font-bold mb-2 uppercase tracking-wide">Category Name</label>
                <input type="text" name="name" id="name" value="{{ $category->name }}" class="appearance-none border-2 border-black w-full py-3 px-4 text-black leading-tight focus:outline-none focus:bg-gray-50 font-mono" required>
                @error('name')
                    <p class="text-red-600 text-xs mt-1 font-bold">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <button type="submit" class="bg-black text-white font-bold py-3 px-8 uppercase tracking-widest border-2 border-black hover:bg-white hover:text-black transition-all shadow-[4px_4px_0_0_#000] hover:shadow-none hover:translate-x-[2px] hover:translate-y-[2px]">
                    Update Category
                </button>
                <a href="{{ route('admin.categories.index') }}" class="inline-block align-baseline font-bold text-sm text-gray-500 hover:text-black uppercase tracking-wider">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
