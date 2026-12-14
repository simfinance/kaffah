@extends('layouts.guest')

@section('title', 'Masuk - Kaffah Store')

@section('content')
<div>
    <div class="mb-8">
        <p class="text-sm font-bold uppercase tracking-widest text-yellow-600">Area pengelola</p>
        <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-gray-900">Masuk ke akun Anda</h2>
        <p class="mt-2 text-sm leading-relaxed text-gray-500">Masukkan email dan kata sandi untuk melanjutkan ke dashboard.</p>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
            <p class="font-semibold">Tidak dapat masuk.</p>
            <p class="mt-1">Periksa kembali email dan kata sandi Anda.</p>
        </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="block text-sm font-semibold text-gray-700">Alamat email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                placeholder="nama@email.com"
                autocomplete="username"
                required
                autofocus
                class="mt-2 block w-full rounded-xl border-gray-300 px-4 py-3 text-sm shadow-sm placeholder-gray-400 focus:border-yellow-400 focus:ring-2 focus:ring-yellow-100 @error('email') border-red-400 @enderror"
            >
            @error('email')
                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-gray-700">Kata sandi</label>
            <input
                id="password"
                name="password"
                type="password"
                placeholder="Masukkan kata sandi"
                autocomplete="current-password"
                required
                class="mt-2 block w-full rounded-xl border-gray-300 px-4 py-3 text-sm shadow-sm placeholder-gray-400 focus:border-yellow-400 focus:ring-2 focus:ring-yellow-100 @error('password') border-red-400 @enderror"
            >
            @error('password')
                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <label for="remember" class="flex items-center cursor-pointer">
            <input
                id="remember"
                name="remember"
                type="checkbox"
                value="1"
                class="h-4 w-4 rounded border-gray-300 text-yellow-500 focus:ring-yellow-400"
            >
            <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
        </label>

        <button
            type="submit"
            class="flex w-full items-center justify-center rounded-xl bg-gray-900 px-5 py-3.5 text-sm font-bold text-white shadow-sm transition duration-150 hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2"
        >
            Masuk ke Dashboard
        </button>
    </form>

    <div class="mt-8 border-t border-gray-200 pt-6 text-center">
        <a href="{{ route('home') }}" class="text-sm font-semibold text-gray-500 transition hover:text-yellow-700">Kembali ke halaman utama</a>
    </div>
</div>
@endsection
