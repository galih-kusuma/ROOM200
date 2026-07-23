@extends('layouts.app')

@section('title', 'Size Guide - ROOM200')

@section('content')
<div class="max-w-4xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12 border-b-4 border-black pb-8">
        <h1 class="text-4xl font-extrabold text-black uppercase tracking-tighter brand-font italic">Size Guide</h1>
        <p class="mt-4 text-xl text-gray-500 font-mono">FIND YOUR PERFECT FIT</p>
    </div>

    <div class="prose prose-lg mx-auto font-mono text-gray-600">
        <p class="mb-8">All measurements are in centimeters (cm). Please measure your favorite garment appearing to lay flat to compare.</p>
        
        <!-- T-Shirts & Tops -->
        <h3 class="text-2xl font-bold uppercase brand-font text-black mt-12 mb-4 border-l-4 border-red-600 pl-4">T-Shirts & Tops</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full border-2 border-black text-sm text-left">
                <thead class="bg-black text-white brand-font uppercase tracking-widest text-lg">
                    <tr>
                        <th class="px-6 py-4">Size</th>
                        <th class="px-6 py-4">Chest</th>
                        <th class="px-6 py-4">Length</th>
                        <th class="px-6 py-4">Shoulder</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-black bg-white font-bold">
                    <tr>
                        <td class="px-6 py-4 border-r-2 border-black">S</td>
                        <td class="px-6 py-4 border-r-2 border-black">52</td>
                        <td class="px-6 py-4 border-r-2 border-black">70</td>
                        <td class="px-6 py-4">48</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 border-r-2 border-black">M</td>
                        <td class="px-6 py-4 border-r-2 border-black">55</td>
                        <td class="px-6 py-4 border-r-2 border-black">72</td>
                        <td class="px-6 py-4">50</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 border-r-2 border-black">L</td>
                        <td class="px-6 py-4 border-r-2 border-black">58</td>
                        <td class="px-6 py-4 border-r-2 border-black">74</td>
                        <td class="px-6 py-4">52</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 border-r-2 border-black">XL</td>
                        <td class="px-6 py-4 border-r-2 border-black">61</td>
                        <td class="px-6 py-4 border-r-2 border-black">76</td>
                        <td class="px-6 py-4">54</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 border-r-2 border-black">XXL</td>
                        <td class="px-6 py-4 border-r-2 border-black">64</td>
                        <td class="px-6 py-4 border-r-2 border-black">78</td>
                        <td class="px-6 py-4">56</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Bottoms -->
        <h3 class="text-2xl font-bold uppercase brand-font text-black mt-12 mb-4 border-l-4 border-red-600 pl-4">Bottoms (Pants & Shorts)</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full border-2 border-black text-sm text-left">
                <thead class="bg-black text-white brand-font uppercase tracking-widest text-lg">
                    <tr>
                        <th class="px-6 py-4">Size</th>
                        <th class="px-6 py-4">Waist</th>
                        <th class="px-6 py-4">Hip</th>
                        <th class="px-6 py-4">Length</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-black bg-white font-bold">
                    <tr>
                        <td class="px-6 py-4 border-r-2 border-black">S (28-30)</td>
                        <td class="px-6 py-4 border-r-2 border-black">76</td>
                        <td class="px-6 py-4 border-r-2 border-black">100</td>
                        <td class="px-6 py-4">98</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 border-r-2 border-black">M (30-32)</td>
                        <td class="px-6 py-4 border-r-2 border-black">81</td>
                        <td class="px-6 py-4 border-r-2 border-black">105</td>
                        <td class="px-6 py-4">100</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 border-r-2 border-black">L (32-34)</td>
                        <td class="px-6 py-4 border-r-2 border-black">86</td>
                        <td class="px-6 py-4 border-r-2 border-black">110</td>
                        <td class="px-6 py-4">102</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 border-r-2 border-black">XL (34-36)</td>
                        <td class="px-6 py-4 border-r-2 border-black">91</td>
                        <td class="px-6 py-4 border-r-2 border-black">115</td>
                        <td class="px-6 py-4">104</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-12 p-6 bg-gray-50 border-2 border-black text-center">
            <p class="uppercase font-bold tracking-widest">Still unsure?</p>
            <p class="mt-2 text-sm">Contact us on WhatsApp for personalized sizing advice.</p>
            <a href="https://wa.me/6285759071245" class="mt-4 inline-block bg-black text-white px-8 py-3 uppercase font-bold hover:bg-red-600 transition">Contact Support</a>
        </div>
    </div>
</div>
@endsection
