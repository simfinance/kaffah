<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TelegramSettingsController extends Controller
{
    public function index()
    {
        return view('settings.index');
    }

    public function show()
    {
        $token = config('services.telegram.bot_token');
        $webhookUrl = rtrim(config('app.url'), '/') . '/api/telegram/webhook';
        $webhookInfo = null;
        $error = null;

        if (empty($token)) {
            $error = 'Bot API Token belum diatur pada file .env hosting.';
        } else {
            try {
                $response = $this->telegramRequest('getWebhookInfo');
                $webhookInfo = $response['result'] ?? null;
            } catch (\Throwable $exception) {
                $error = 'Tidak dapat menghubungi Telegram API. Periksa koneksi hosting dan konfigurasi bot.';
            }
        }

        return view('settings.telegram', compact('webhookUrl', 'webhookInfo', 'error'));
    }

    public function register(Request $request)
    {
        $token = config('services.telegram.bot_token');
        $secret = (string) config('services.telegram.webhook_secret');
        $webhookUrl = rtrim(config('app.url'), '/') . '/api/telegram/webhook';

        if (empty($token)) {
            return back()->with('error', 'Bot API Token belum diatur pada file .env hosting.');
        }

        if (!Str::startsWith($webhookUrl, 'https://')) {
            return back()->with('error', 'APP_URL harus menggunakan HTTPS yang valid sebelum webhook didaftarkan.');
        }

        if ($secret === '' || !preg_match('/^[A-Za-z0-9_-]{1,256}$/', $secret)) {
            return back()->with('error', 'TELEGRAM_WEBHOOK_SECRET belum diatur atau formatnya tidak valid.');
        }

        try {
            $this->telegramRequest('setWebhook', [
                'url' => $webhookUrl,
                'secret_token' => $secret,
                'allowed_updates' => ['message'],
                'drop_pending_updates' => false,
            ]);

            return redirect()
                ->route('settings.telegram')
                ->with('success', 'Webhook Telegram berhasil didaftarkan.');
        } catch (\Throwable $exception) {
            return back()->with('error', 'Gagal mendaftarkan webhook. Periksa konfigurasi bot dan koneksi hosting.');
        }
    }

    public function remove()
    {
        if (empty(config('services.telegram.bot_token'))) {
            return back()->with('error', 'Bot API Token belum diatur pada file .env hosting.');
        }

        try {
            $this->telegramRequest('deleteWebhook', [
                'drop_pending_updates' => false,
            ]);

            return redirect()
                ->route('settings.telegram')
                ->with('success', 'Webhook Telegram berhasil dilepas.');
        } catch (\Throwable $exception) {
            return back()->with('error', 'Gagal melepas webhook. Periksa konfigurasi bot dan koneksi hosting.');
        }
    }

    private function telegramRequest($method, array $payload = [])
    {
        $client = new Client([
            'base_uri' => 'https://api.telegram.org/',
            'timeout' => 15,
            'connect_timeout' => 5,
        ]);

        $response = $client->post(
            'bot' . config('services.telegram.bot_token') . '/' . $method,
            ['json' => $payload]
        );

        $result = json_decode((string) $response->getBody(), true);

        if (empty($result['ok'])) {
            throw new \RuntimeException($result['description'] ?? 'Telegram API mengembalikan respons gagal.');
        }

        return $result;
    }
}
