@extends('layouts.app')

@section('title', __('messages.register') . ' - ROOM200')

@section('content')
<div class="flex items-center justify-center min-h-[calc(100vh-200px)] bg-white py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <h2 class="mt-6 text-center text-4xl font-extrabold text-black uppercase tracking-tighter brand-font">
                {{ __('messages.register') }}
            </h2>
            <p class="mt-2 text-center text-sm text-gray-500 font-mono uppercase tracking-widest">
                CREATE YOUR ACCOUNT
            </p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-600 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-600" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <ul class="list-disc list-inside text-sm text-red-600 font-mono">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form class="mt-8 space-y-6" action="{{ route('register') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label for="name" class="sr-only">Full Name</label>
                    <input id="name" name="name" type="text" autocomplete="name" required class="appearance-none relative block w-full px-3 py-3 border-2 border-black placeholder-gray-500 text-black focus:outline-none focus:ring-0 focus:border-black focus:bg-gray-50 sm:text-sm font-mono" placeholder="FULL NAME">
                </div>
                <div>
                    <label for="email" class="sr-only">Email address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required class="appearance-none relative block w-full px-3 py-3 border-2 border-black placeholder-gray-500 text-black focus:outline-none focus:ring-0 focus:border-black focus:bg-gray-50 sm:text-sm font-mono" placeholder="EMAIL ADDRESS">
                </div>
                <div>
                    <label for="password" class="sr-only">Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required class="appearance-none relative block w-full px-3 py-3 border-2 border-black placeholder-gray-500 text-black focus:outline-none focus:ring-0 focus:border-black focus:bg-gray-50 sm:text-sm font-mono" placeholder="PASSWORD">
                </div>
                <div>
                    <label for="password_confirmation" class="sr-only">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="appearance-none relative block w-full px-3 py-3 border-2 border-black placeholder-gray-500 text-black focus:outline-none focus:ring-0 focus:border-black focus:bg-gray-50 sm:text-sm font-mono" placeholder="CONFIRM PASSWORD">
                </div>
            </div>

            <div>
                <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border-2 border-black text-sm font-bold uppercase tracking-widest text-white bg-black hover:bg-white hover:text-black transition-colors duration-300 shadow-[4px_4px_0_0_#000] hover:shadow-none hover:translate-x-[2px] hover:translate-y-[2px]">
                    {{ __('messages.register') }}
                </button>
            </div>
        </form>
        
        <div class="text-center mt-6">
            <p class="text-sm font-mono text-gray-600">
                ALREADY HAVE AN ACCOUNT? 
                <a href="{{ route('login') }}" class="font-bold text-black border-b-2 border-black hover:bg-black hover:text-white transition-colors uppercase tracking-wider">
                    {{ __('messages.login') }}
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
