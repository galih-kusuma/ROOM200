@extends('layouts.admin')

@section('title', 'Manage Orders')

@section('content')
<div class="flex flex-col">
    <div class="flex justify-between items-center py-4 mb-6">
        <div>
            <h1 class="text-3xl font-extrabold text-black uppercase tracking-tighter brand-font">Orders</h1>
            <p class="mt-1 text-sm text-gray-500 font-mono uppercase tracking-widest">Track & Manage Orders</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <div class="inline-block min-w-full align-middle">
            <div class="border-2 border-black bg-white">
                <table class="min-w-full divide-y-2 divide-black">
                    <thead class="bg-gray-100">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-black uppercase tracking-widest font-mono border-b-2 border-black">Order ID</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-black uppercase tracking-widest font-mono border-b-2 border-black">Customer</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-black uppercase tracking-widest font-mono border-b-2 border-black">Items</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-black uppercase tracking-widest font-mono border-b-2 border-black">Total</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-black uppercase tracking-widest font-mono border-b-2 border-black">Date & Payment</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-black uppercase tracking-widest font-mono border-b-2 border-black">Status</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-black uppercase tracking-widest font-mono border-b-2 border-black">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($orders as $order)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-black border-b border-gray-200 font-mono">
                                #{{ $order->id }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap border-b border-gray-200">
                                <div class="text-sm font-bold text-black uppercase tracking-wider">{{ $order->user->name }}</div>
                                <div class="text-xs text-gray-500 font-mono">{{ $order->user->email }}</div>
                            </td>
                            <td class="px-6 py-4 border-b border-gray-200">
                                <ul class="list-disc list-inside text-xs font-mono text-gray-700">
                                    @foreach($order->items as $item)
                                        <li>
                                            <span class="font-bold">{{ $item->product ? $item->product->name : 'Unknown Product' }}</span>
                                            (Size: {{ $item->size }}, Qty: {{ $item->quantity }})
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-black border-b border-gray-200 font-mono">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono border-b border-gray-200">
                                <div class="font-bold text-black">{{ $order->created_at->format('M d, Y') }}</div>
                                @if($order->payment_method == 'bank_transfer')
                                    <div class="text-xs mt-1 uppercase tracking-wider">Bank Transfer</div>
                                    @if($order->payment_proof)
                                        <a href="{{ asset($order->payment_proof) }}" target="_blank" class="block mt-1 text-black hover:bg-black hover:text-white text-xs font-bold underline uppercase tracking-widest transition-colors">View Proof</a>
                                    @else
                                        <span class="text-red-600 text-xs font-bold italic">No Proof</span>
                                    @endif
                                @else
                                    <div class="text-xs mt-1 uppercase tracking-wider">{{ $order->payment_method ?? 'COD' }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap border-b border-gray-200">
                                @if($order->status == 'completed')
                                    <span class="px-2 py-1 text-xs font-bold uppercase tracking-widest bg-black text-white border border-black">Completed</span>
                                @elseif($order->status == 'processing')
                                    <span class="px-2 py-1 text-xs font-bold uppercase tracking-widest bg-white text-black border-2 border-black">Processing</span>
                                @elseif($order->status == 'cancelled')
                                    <span class="px-2 py-1 text-xs font-bold uppercase tracking-widest bg-red-600 text-white border border-red-600">Cancelled</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-bold uppercase tracking-widest bg-gray-200 text-gray-600 border border-gray-400">Pending</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium border-b border-gray-200">
                                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="flex items-center space-x-2">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="text-xs font-mono uppercase tracking-widest border-2 border-black focus:outline-none focus:ring-0 focus:border-black py-1 px-2 bg-white text-black">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    <button type="submit" class="text-black hover:bg-black hover:text-white border-2 border-black px-3 py-1 text-xs font-bold uppercase tracking-widest transition-colors shadow-[2px_2px_0_0_#000] hover:shadow-none hover:translate-x-[1px] hover:translate-y-[1px]">
                                        Update
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500 font-mono uppercase tracking-widest">
                                No orders found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
