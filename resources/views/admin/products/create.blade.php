@extends('layouts.admin')

@section('title', 'Add Product')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white border-2 border-black p-8">
        <h2 class="text-3xl font-extrabold text-black uppercase tracking-tighter brand-font mb-8">Add New Product</h2>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @if ($errors->any())
                <div class="mb-6 bg-red-100 border-2 border-red-600 text-red-700 px-4 py-3 relative" role="alert">
                    <strong class="font-bold font-mono uppercase tracking-wider">Error!</strong>
                    <ul class="mt-2 text-sm font-mono list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-black text-sm font-bold mb-2 uppercase tracking-wide" for="name">Product Name</label>
                    <input type="text" name="name" id="name" class="appearance-none border-2 border-black w-full py-3 px-4 text-black leading-tight focus:outline-none focus:bg-gray-50 font-mono" required>
                </div>
                <div>
                    <label class="block text-black text-sm font-bold mb-2 uppercase tracking-wide" for="category_id">Category</label>
                    <div class="relative">
                        <select name="category_id" id="category_id" class="appearance-none border-2 border-black w-full py-3 px-4 text-black leading-tight focus:outline-none focus:bg-gray-50 font-mono" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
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
                        <option value="T-Shirt">T-Shirt</option>
                        <option value="Top">Tops / Jerseys</option>
                        <option value="Sweatshirt">Sweatshirt</option>
                        <option value="Jacket">Jacket</option>
                        <option value="Knit">Knitwear</option>
                        <option value="Pant">Bottoms</option>
                        <option value="Short">Shorts</option>
                        <option value="Denim">Denim</option>
                        <option value="Hat">Hat</option>
                        <option value="Bag">Bag</option>
                        <option value="Accessory">Accessories</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-black">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                    </div>
                </div>
            </div>

            <div class="mb-6 grid grid-cols-2 gap-4">
                <div>
                     <label class="block text-black text-sm font-bold mb-2 uppercase tracking-wide" for="price">Price (Rp)</label>
                     <input class="appearance-none border-2 border-black w-full py-3 px-4 text-black leading-tight focus:outline-none focus:bg-gray-50 font-mono" id="price" type="number" step="0.01" name="price" placeholder="Product Price" required>
                </div>
                <div>
                     <label class="block text-black text-sm font-bold mb-2 uppercase tracking-wide" for="sale_price">Sale Price (Rp)</label>
                     <input class="appearance-none border-2 border-black w-full py-3 px-4 text-black leading-tight focus:outline-none focus:bg-gray-50 font-mono" id="sale_price" type="number" step="0.01" name="sale_price" placeholder="Discounted Price (Optional)">
                     <p class="text-xs text-gray-500 mt-1">Leave empty if not on sale. Must be lower than Price.</p>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-black text-sm font-bold mb-2 uppercase tracking-wide">Stock per Size</label>
                
                <!-- Standard Sizes -->
                <div id="standard-sizes" class="grid grid-cols-5 gap-4">
                    @foreach(['S', 'M', 'L', 'XL', 'XXL'] as $size)
                    <div>
                        <label class="block text-xs font-bold mb-1 font-mono text-center">{{ $size }}</label>
                        <input type="number" name="sizes[{{ $size }}]" class="appearance-none border-2 border-black w-full py-2 px-1 text-center text-black leading-tight focus:outline-none focus:bg-gray-50 font-mono" value="0" min="0">
                    </div>
                    @endforeach
                </div>

                <!-- Accessory Size -->
                <div id="accessory-size" class="hidden">
                    <div>
                         <label class="block text-xs font-bold mb-1 font-mono">All Size</label>
                         <input type="number" name="sizes[All Size]" class="appearance-none border-2 border-black w-full py-2 px-4 text-black leading-tight focus:outline-none focus:bg-gray-50 font-mono" value="0" disabled min="0">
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
                <input type="file" name="image" id="image" accept="image/*" class="appearance-none border-2 border-black w-full py-3 px-4 text-black leading-tight focus:outline-none focus:bg-gray-50 font-mono file:mr-4 file:py-2 file:px-4 file:border-0 file:font-bold file:bg-black file:text-white hover:file:bg-gray-800">
                <p class="text-xs text-gray-500 mt-1">Accepted formats: JPG, PNG, GIF (Max 2MB)</p>
            </div>

            <div class="mb-8">
                <label class="block text-black text-sm font-bold mb-2 uppercase tracking-wide" for="description">Description</label>
                <textarea name="description" id="description" rows="4" class="appearance-none border-2 border-black w-full py-3 px-4 text-black leading-tight focus:outline-none focus:bg-gray-50 font-mono"></textarea>
            </div>

            <div class="flex items-center justify-between">
                <button class="bg-black text-white font-bold py-3 px-8 uppercase tracking-widest border-2 border-black hover:bg-white hover:text-black transition-all shadow-[4px_4px_0_0_#000] hover:shadow-none hover:translate-x-[2px] hover:translate-y-[2px]" type="submit">
                    Create Product
                </button>
                <a class="inline-block align-baseline font-bold text-sm text-gray-500 hover:text-black uppercase tracking-wider" href="{{ route('admin.products.index') }}">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
