@extends('layouts.admin')

@section('title', 'Integrasi Telegram')
@section('page-heading', 'Integrasi Telegram')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('settings.index') }}" class="inline-flex items-center text-sm font-semibold text-yellow-800 hover:text-yellow-900">
            <span class="mr-2" aria-hidden="true">←</span>
            Kembali ke Setting
        </a>
        <p class="mt-5 text-xs font-bold tracking-widest text-yellow-700 uppercase">KAFFAH ADMIN BOT</p>
        <h2 class="mt-2 text-3xl font-bold text-gray-900" style="font-family: var(--kf-serif);">Webhook Telegram</h2>
        <p class="mt-2 text-sm leading-6 text-gray-500">Hubungkan bot Telegram ke aplikasi Kaffah agar pesan dapat diterima oleh server.</p>
    </div>

    @if (session('success'))
        <div class="p-4 mb-5 text-sm text-green-800 bg-green-50 border border-green-200 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error') || $error)
        <div class="p-4 mb-5 text-sm text-red-800 bg-red-50 border border-red-200 rounded-xl">
            {{ session('error') ?: $error }}
        </div>
    @endif

    <section class="p-5 mb-5 bg-white border border-gray-200 rounded-2xl shadow-sm">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h3 class="text-base font-bold text-gray-900">Status webhook</h3>
                <p class="mt-1 text-xs text-gray-500">Informasi langsung dari Telegram Bot API.</p>
            </div>
            @if ($webhookInfo && !empty($webhookInfo['url']))
                <span class="px-3 py-1 text-xs font-bold text-green-700 bg-green-100 rounded-full">Terdaftar</span>
            @else
                <span class="px-3 py-1 text-xs font-bold text-yellow-800 bg-yellow-100 rounded-full">Belum terdaftar</span>
            @endif
        </div>

        <div class="mt-5 space-y-4">
            <div>
                <p class="text-xs font-semibold text-gray-500">URL tujuan aplikasi</p>
                <div class="flex items-start gap-2 mt-2">
                    <code class="flex-1 min-w-0 p-3 text-xs leading-5 text-gray-700 break-all bg-gray-50 border border-gray-200 rounded-lg">{{ $webhookUrl }}</code>
                    <button type="button" onclick="navigator.clipboard.writeText(@json($webhookUrl))" class="flex-none px-3 py-3 text-xs font-bold text-yellow-800 bg-yellow-50 border border-yellow-200 rounded-lg">Salin</button>
                </div>
            </div>

            @if ($webhookInfo)
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="p-3 bg-gray-50 rounded-xl">
                        <p class="text-xs text-gray-500">Update tertunda</p>
                        <p class="mt-1 text-lg font-bold text-gray-900">{{ $webhookInfo['pending_update_count'] ?? 0 }}</p>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-xl">
                        <p class="text-xs text-gray-500">Koneksi terakhir</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900">{{ !empty($webhookInfo['last_error_date']) ? date('d/m/Y H:i:s', $webhookInfo['last_error_date']) : 'Tidak ada error tercatat' }}</p>
                    </div>
                </div>

                @if (!empty($webhookInfo['last_error_message']))
                    <div class="p-3 text-xs text-red-700 bg-red-50 rounded-xl">
                        <strong>Pesan error Telegram:</strong>
                        <p class="mt-1 break-words">{{ $webhookInfo['last_error_message'] }}</p>
                    </div>
                @endif
            @endif
        </div>
    </section>

    <section class="p-5 mb-5 bg-white border border-gray-200 rounded-2xl shadow-sm">
        <h3 class="text-base font-bold text-gray-900">Pendaftaran webhook</h3>
        <p class="mt-2 text-sm leading-6 text-gray-500">Pastikan Bot API Token dan TELEGRAM_WEBHOOK_SECRET sudah diisi di file .env hosting, serta APP_URL menggunakan alamat HTTPS yang aktif.</p>

        <form method="POST" action="{{ route('settings.telegram.register') }}" class="mt-5">
            @csrf
            <button type="submit" class="inline-flex items-center justify-center w-full px-5 py-3 text-sm font-bold text-gray-900 bg-yellow-400 rounded-xl shadow-sm hover:bg-yellow-300 sm:w-auto">
                Daftarkan / Perbarui Webhook
            </button>
        </form>
    </section>

    <section class="p-5 bg-white border border-red-100 rounded-2xl shadow-sm">
        <h3 class="text-base font-bold text-gray-900">Lepaskan webhook</h3>
        <p class="mt-2 text-sm leading-6 text-gray-500">Gunakan jika ingin memutus sementara koneksi bot dari aplikasi Kaffah. Pesan yang tertunda tidak akan dihapus.</p>

        <form method="POST" action="{{ route('settings.telegram.remove') }}" class="mt-5"
            data-confirm="Lepaskan webhook Telegram sekarang? Pesan yang tertunda tidak akan dihapus."
            data-confirm-title="Lepaskan webhook?"
            data-confirm-button="Ya, lepaskan">
            @csrf
            <button type="submit" class="inline-flex items-center justify-center w-full px-5 py-3 text-sm font-bold text-red-700 bg-red-50 border border-red-200 rounded-xl hover:bg-red-100 sm:w-auto">
                Lepaskan Webhook
            </button>
        </form>
    </section>
</div>
@endsection
