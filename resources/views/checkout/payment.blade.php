@extends('layouts.app')

@section('title', 'Payment Confirmation - ROOM200')

@section('content')
<div class="max-w-3xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12 border-b-4 border-black pb-8">
        <h1 class="text-4xl font-extrabold text-black uppercase tracking-tighter brand-font italic">Payment Confirmation</h1>
        <p class="mt-4 text-xl text-gray-500 font-mono">ORDER #{{ $order->id }}</p>
    </div>

    <div class="bg-gray-50 border-2 border-black p-8 mb-8">
        <div class="text-center">
            <p class="text-lg font-mono text-gray-600 mb-2">Total Amount Due:</p>
            <p class="text-5xl font-bold text-red-600 brand-font mb-8">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
            
            <div class="bg-white border-2 border-black p-6 inline-block w-full max-w-md">
                <p class="text-sm font-bold uppercase tracking-widest text-gray-500 mb-2">Please transfer to BCA:</p>
                <p class="text-3xl font-mono font-bold text-black tracking-widest">8470593394</p>
                <p class="mt-2 text-sm text-gray-400 font-mono">A/N ROOM200 STORE</p>
            </div>
        </div>
    </div>

    <div class="bg-white border-2 border-black p-8">
        <h3 class="text-2xl font-bold uppercase tracking-wide brand-font mb-6">Upload Payment Proof</h3>
        
        <form action="{{ route('orders.payment.upload', $order->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-6">
                <label class="block text-sm font-bold uppercase tracking-widest text-gray-700 mb-2" for="payment_proof">
                    Select Image
                </label>
                <input class="block w-full text-sm text-gray-900 border-2 border-black cursor-pointer bg-gray-50 focus:outline-none p-2 font-mono" id="payment_proof" name="payment_proof" type="file" accept="image/*" required>
                <p class="mt-1 text-xs text-gray-500 font-mono">JPG, PNG, or JPEG. Max 2MB.</p>
            </div>

            <button type="submit" class="w-full bg-black text-white py-4 text-xl font-bold uppercase tracking-widest hover:bg-red-600 transition-colors duration-300">
                Confirm Payment
            </button>
        </form>
    </div>
</div>
@endsection
