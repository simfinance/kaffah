@extends('layouts.app')

@section('title', 'Masuk - Kaffah Store')

@section('content')
<section class="min-h-screen flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md bg-white rounded-3xl border border-gray-100 shadow-sm p-8">
        <div class="text-center">
            <div class="mx-auto w-12 h-12 rounded-2xl bg-yellow-400 flex items-center justify-center text-xl font-extrabold text-gray-900">K</div>
            <h1 class="mt-5 text-2xl font-bold text-gray-900">Selamat datang kembali</h1>
            <p class="mt-2 text-sm text-gray-500">Masuk untuk mengelola Kaffah Store.</p>
        </div>

        <form method="POST" action="{{ route('login.submit') }}" class="mt-8 space-y-5">
            @csrf
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-2 w-full rounded-xl border-gray-300 focus:border-yellow-400 focus:ring-yellow-400">
                @error('email')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700">Kata sandi</label>
                <input id="password" name="password" type="password" required class="mt-2 w-full rounded-xl border-gray-300 focus:border-yellow-400 focus:ring-yellow-400">
                @error('password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center text-sm text-gray-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-gray-300 text-yellow-500 focus:ring-yellow-400">
                <span class="ml-2">Ingat saya</span>
            </label>

            <button type="submit" class="w-full rounded-xl bg-gray-900 py-3 text-white font-bold hover:bg-gray-700">Masuk</button>
        </form>
    </div>
</section>
@endsection
