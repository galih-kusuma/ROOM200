@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white border-2 border-black p-8">
        <h2 class="text-3xl font-extrabold text-black uppercase tracking-tighter brand-font mb-8">Edit Product</h2>

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-black text-sm font-bold mb-2 uppercase tracking-wide" for="name">Product Name</label>
                    <input type="text" name="name" id="name" value="{{ $product->name }}" class="appearance-none border-2 border-black w-full py-3 px-4 text-black leading-tight focus:outline-none focus:bg-gray-50 font-mono" required>
                </div>
                <div>
                    <label class="block text-black text-sm font-bold mb-2 uppercase tracking-wide" for="category_id">Category</label>
                    <div class="relative">
                        <select name="category_id" id="category_id" class="appearance-none border-2 border-black w-full py-3 px-4 text-black leading-tight focus:outline-none focus:bg-gray-50 font-mono" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-black">
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-black text-sm font-bold mb-2 uppercase tracking-wide" for="type">Product Type</label>
                <div class="relative">
                    <select name="type" id="type" class="appearance-none border-2 border-black w-full py-3 px-4 text-black leading-tight focus:outline-none focus:bg-gray-50 font-mono">
                        <option value="">Select Type (Optional)</option>
                        <option value="T-Shirt" {{ $product->type == 'T-Shirt' ? 'selected' : '' }}>T-Shirt</option>
                        <option value="Top" {{ $product->type == 'Top' ? 'selected' : '' }}>Tops / Jerseys</option>
                        <option value="Sweatshirt" {{ $product->type == 'Sweatshirt' ? 'selected' : '' }}>Sweatshirt</option>
                        <option value="Jacket" {{ $product->type == 'Jacket' ? 'selected' : '' }}>Jacket</option>
                        <option value="Knit" {{ $product->type == 'Knit' ? 'selected' : '' }}>Knitwear</option>
                        <option value="Pant" {{ $product->type == 'Pant' ? 'selected' : '' }}>Bottoms</option>
                        <option value="Short" {{ $product->type == 'Short' ? 'selected' : '' }}>Shorts</option>
                        <option value="Denim" {{ $product->type == 'Denim' ? 'selected' : '' }}>Denim</option>
                        <option value="Hat" {{ $product->type == 'Hat' ? 'selected' : '' }}>Hat</option>
                        <option value="Bag" {{ $product->type == 'Bag' ? 'selected' : '' }}>Bag</option>
                        <option value="Accessory" {{ $product->type == 'Accessory' ? 'selected' : '' }}>Accessories</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-black">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                    </div>
                </div>
            </div>



            <div class="mb-6">
                <label class="block text-black text-sm font-bold mb-2 uppercase tracking-wide">Stock per Size</label>
                
                <!-- Standard Sizes -->
                <div id="standard-sizes" class="grid grid-cols-5 gap-4">
                    @foreach(['S', 'M', 'L', 'XL', 'XXL'] as $size)
                    @php
                        $sizeStock = $product->sizes->where('size', $size)->first()->stock ?? 0;
                    @endphp
                    <div>
                        <label class="block text-xs font-bold mb-1 font-mono text-center">{{ $size == 'XXL' ? '2XL' : $size }}</label>
                        <input type="number" name="sizes[{{ $size }}]" class="appearance-none border-2 border-black w-full py-2 px-1 text-center text-black leading-tight focus:outline-none focus:bg-gray-50 font-mono" value="{{ $sizeStock }}" min="0">
                    </div>
                    @endforeach
                </div>

                <!-- Accessory Size -->
                <div id="accessory-size" class="hidden">
                    @php
                        $allSizeStock = $product->sizes->where('size', 'All Size')->first()->stock ?? 0;
                    @endphp
                    <div>
                         <label class="block text-xs font-bold mb-1 font-mono">All Size</label>
                         <input type="number" name="sizes[All Size]" class="appearance-none border-2 border-black w-full py-2 px-4 text-black leading-tight focus:outline-none focus:bg-gray-50 font-mono" value="{{ $allSizeStock }}" disabled min="0">
                    </div>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const categorySelect = document.getElementById('category_id');
                    const standardSizes = document.getElementById('standard-sizes');
                    const accessorySize = document.getElementById('accessory-size');
                    const standardInputs = standardSizes.querySelectorAll('input');
                    const accessoryInput = accessorySize.querySelector('input');
            
                    function toggleSizes() {
                        const selectedOption = categorySelect.options[categorySelect.selectedIndex];
                        const categoryName = selectedOption ? selectedOption.text.trim().toLowerCase() : '';
            
                        if (categoryName === 'accessories') {
                            standardSizes.classList.add('hidden');
                            accessorySize.classList.remove('hidden');
                            standardInputs.forEach(input => input.disabled = true);
                            accessoryInput.disabled = false;
                        } else {
                            standardSizes.classList.remove('hidden');
                            accessorySize.classList.add('hidden');
                            standardInputs.forEach(input => input.disabled = false);
                            accessoryInput.disabled = true;
                        }
                    }
            
                    categorySelect.addEventListener('change', toggleSizes);
                    toggleSizes(); // Run on load
                });
            </script>

            <div class="mb-6">
                <label class="block text-black text-sm font-bold mb-2 uppercase tracking-wide" for="image">Product Image</label>
                @if($product->image)
                    <div class="mb-3">
                        <p class="text-xs text-gray-600 mb-1 font-mono">Current Image:</p>
                        <img src="{{ asset($product->image) }}" alt="Current product image" class="w-32 h-32 object-cover border-2 border-black">
                    </div>
                @endif
                <input type="file" name="image" id="image" accept="image/*" class="appearance-none border-2 border-black w-full py-3 px-4 text-black leading-tight focus:outline-none focus:bg-gray-50 font-mono file:mr-4 file:py-2 file:px-4 file:border-0 file:font-bold file:bg-black file:text-white hover:file:bg-gray-800">
                <p class="text-xs text-gray-500 mt-1">Leave empty to keep current image. Accepted formats: JPG, PNG, GIF (Max 2MB)</p>
            </div>

            <div class="mb-6 grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-black text-sm font-bold mb-2 uppercase tracking-wide" for="price">Price (Rp)</label>
                    <input class="appearance-none border-2 border-black w-full py-3 px-4 text-black leading-tight focus:outline-none focus:bg-gray-50 font-mono" id="price" type="number" name="price" value="{{ $product->price }}" required>
                </div>
                <div>
                    <label class="block text-black text-sm font-bold mb-2 uppercase tracking-wide" for="sale_price">Sale Price (Rp)</label>
                    <input class="appearance-none border-2 border-black w-full py-3 px-4 text-black leading-tight focus:outline-none focus:bg-gray-50 font-mono" id="sale_price" type="number" name="sale_price" value="{{ $product->sale_price }}" placeholder="Discounted Price (Optional)">
                    <p class="text-xs text-gray-500 mt-1">Leave empty if not on sale.</p>
                </div>
            </div>

            <div class="mb-8">
                <label class="block text-black text-sm font-bold mb-2 uppercase tracking-wide" for="description">Description</label>
                <textarea name="description" id="description" rows="4" class="appearance-none border-2 border-black w-full py-3 px-4 text-black leading-tight focus:outline-none focus:bg-gray-50 font-mono">{{ $product->description }}</textarea>
            </div>

            <div class="flex items-center justify-between">
                <button class="bg-black text-white font-bold py-3 px-8 uppercase tracking-widest border-2 border-black hover:bg-white hover:text-black transition-all shadow-[4px_4px_0_0_#000] hover:shadow-none hover:translate-x-[2px] hover:translate-y-[2px]" type="submit">
                    Update Product
                </button>
                <a class="inline-block align-baseline font-bold text-sm text-gray-500 hover:text-black uppercase tracking-wider" href="{{ route('admin.products.index') }}">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
