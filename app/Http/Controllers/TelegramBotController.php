<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TelegramBotController extends Controller
{
    public function webhook(Request $request)
    {
        $secret = (string) config('services.telegram.webhook_secret');
        $providedSecret = (string) $request->header('X-Telegram-Bot-Api-Secret-Token');

        if ($secret === '' || $providedSecret === '' || !hash_equals($secret, $providedSecret)) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        if (empty(config('services.telegram.bot_token'))) {
            return response()->json(['message' => 'Telegram bot is not configured.'], 503);
        }

        $update = $request->all();
        $message = $update['message'] ?? null;

        if (!$message || empty($message['from']['id']) || empty($message['chat']['id'])) {
            return response()->json(['ok' => true]);
        }

        $telegramUserId = (int) $message['from']['id'];
        $chatId = (int) $message['chat']['id'];
        $updateId = (int) ($update['update_id'] ?? 0);

        if (($message['chat']['type'] ?? '') !== 'private' || $telegramUserId !== $chatId) {
            return response()->json(['ok' => true]);
        }

        $this->bootstrapOwner();

        $session = DB::table('telegram_bot_sessions')
            ->where('telegram_user_id', $telegramUserId)
            ->first();

        if ($session && $updateId > 0 && $session->last_update_id >= $updateId) {
            return response()->json(['ok' => true]);
        }

        DB::table('telegram_bot_sessions')->updateOrInsert(
            ['telegram_user_id' => $telegramUserId],
            [
                'chat_id' => $chatId,
                'last_update_id' => $updateId ?: null,
                'updated_at' => now(),
                'created_at' => $session->created_at ?? now(),
            ]
        );

        $text = trim($message['text'] ?? '');
        if ($text === '') {
            return response()->json(['ok' => true]);
        }

        $sender = $message['from'];
        $admin = DB::table('telegram_admins')
            ->where('telegram_user_id', $telegramUserId)
            ->first();

        if (preg_match('/^\/daftar(?:@\w+)?$/i', $text)) {
            $this->registerAdmin($sender, $chatId, $admin);

            return response()->json(['ok' => true]);
        }

        if (!$admin || $admin->status !== 'active') {
            $this->sendMessage(
                $chatId,
                "Akun Anda belum memiliki akses Kaffah Admin Bot.\nKirim /daftar untuk mengajukan akses."
            );

            return response()->json(['ok' => true]);
        }

        $this->handleCommand($text, $sender, $chatId, $admin);

        return response()->json(['ok' => true]);
    }

    private function bootstrapOwner()
    {
        $ownerId = (int) config('services.telegram.owner_id');

        if ($ownerId <= 0) {
            return;
        }

        $owner = DB::table('telegram_admins')
            ->where('telegram_user_id', $ownerId)
            ->first();

        $ownerData = [
            'role' => 'owner',
            'status' => 'active',
            'approved_at' => now(),
            'updated_at' => now(),
        ];

        if ($owner) {
            DB::table('telegram_admins')
                ->where('telegram_user_id', $ownerId)
                ->update($ownerData);
        } else {
            $ownerData['telegram_user_id'] = $ownerId;
            $ownerData['created_at'] = now();

            DB::table('telegram_admins')->insert($ownerData);
        }
    }

    private function registerAdmin(array $sender, $chatId, $admin)
    {
        $telegramUserId = (int) $sender['id'];

        if ($admin && $admin->status === 'active') {
            $this->sendMessage($chatId, 'Akun Anda sudah terdaftar dan aktif sebagai ' . $admin->role . '.');

            return;
        }

        if ($admin && $admin->status === 'pending') {
            $this->sendMessage($chatId, 'Permintaan akses Anda masih menunggu persetujuan Owner.');

            return;
        }

        DB::table('telegram_admins')->updateOrInsert(
            ['telegram_user_id' => $telegramUserId],
            [
                'username' => $sender['username'] ?? null,
                'first_name' => $sender['first_name'] ?? null,
                'last_name' => $sender['last_name'] ?? null,
                'role' => 'admin',
                'status' => 'pending',
                'requested_at' => now(),
                'approved_at' => null,
                'updated_at' => now(),
                'created_at' => $admin->created_at ?? now(),
            ]
        );

        $this->sendMessage($chatId, 'Permintaan akses berhasil dikirim. Tunggu persetujuan Owner.');
        $this->notifyOwner(
            "Permintaan admin baru:\n"
            . $this->formatAdmin($sender)
            . "\nTelegram ID: " . $telegramUserId
            . "\n\nSetujui: /setujui " . $telegramUserId
            . "\nTolak: /tolak " . $telegramUserId
        );
    }

    private function handleCommand($text, array $sender, $chatId, $admin)
    {
        $parts = preg_split('/\s+/', trim($text));
        $command = strtolower(explode('@', $parts[0])[0]);
        $targetId = isset($parts[1]) && ctype_digit($parts[1]) ? (int) $parts[1] : 0;
        $isOwner = $admin->role === 'owner';

        if ($command === '/start' || $command === '/menu') {
            $this->sendMessage($chatId, $this->menuMessage($isOwner));

            return;
        }

        if ($command === '/batal') {
            DB::table('telegram_bot_sessions')
                ->where('telegram_user_id', (int) $sender['id'])
                ->update([
                    'state' => null,
                    'payload' => null,
                    'updated_at' => now(),
                ]);

            $this->sendMessage($chatId, 'Proses yang sedang berjalan dibatalkan.');

            return;
        }

        if ($command === '/admin') {
            $admins = DB::table('telegram_admins')
                ->orderByRaw("CASE role WHEN 'owner' THEN 0 ELSE 1 END")
                ->orderBy('first_name')
                ->get();

            $lines = ['Daftar akses Kaffah Admin Bot:'];

            foreach ($admins as $item) {
                $name = trim(($item->first_name ?? '') . ' ' . ($item->last_name ?? ''));
                $lines[] = ($item->role === 'owner' ? '[OWNER] ' : '[ADMIN] ')
                    . ($name !== '' ? $name : 'Tanpa nama')
                    . ' — ' . $item->telegram_user_id
                    . ' — ' . strtoupper($item->status);
            }

            $this->sendMessage($chatId, implode("\n", $lines));

            return;
        }

        if (in_array($command, ['/setujui', '/tolak', '/nonaktifkan', '/aktifkan'], true)) {
            if (!$isOwner) {
                $this->sendMessage($chatId, 'Hanya Owner yang dapat mengelola akses admin.');

                return;
            }

            if ($targetId <= 0 || $targetId === (int) config('services.telegram.owner_id')) {
                $this->sendMessage($chatId, 'Telegram ID tidak valid atau merupakan akun Owner.');

                return;
            }

            $target = DB::table('telegram_admins')
                ->where('telegram_user_id', $targetId)
                ->first();

            if (!$target) {
                $this->sendMessage($chatId, 'Akun tersebut belum pernah mengajukan akses.');

                return;
            }

            $statuses = [
                '/setujui' => 'active',
                '/tolak' => 'rejected',
                '/nonaktifkan' => 'inactive',
                '/aktifkan' => 'active',
            ];

            DB::table('telegram_admins')
                ->where('telegram_user_id', $targetId)
                ->update([
                    'status' => $statuses[$command],
                    'approved_at' => $command === '/setujui' || $command === '/aktifkan' ? now() : $target->approved_at,
                    'updated_at' => now(),
                ]);

            $this->sendMessage($chatId, 'Status akses ' . $targetId . ' berhasil diubah menjadi ' . $statuses[$command] . '.');
            $this->notifyUser($targetId, 'Status akses Kaffah Admin Bot Anda sekarang: ' . strtoupper($statuses[$command]) . '.');

            return;
        }

        if ($command === '/daftar') {
            $this->sendMessage($chatId, 'Akun Anda sudah terdaftar.');

            return;
        }

        if ($command === '/po') {
            $this->sendMessage($chatId, 'Fitur input PO Jahit melalui Telegram akan disambungkan pada tahap berikutnya.');

            return;
        }

        $this->sendMessage($chatId, 'Perintah tidak dikenali. Kirim /menu untuk melihat perintah yang tersedia.');
    }

    private function menuMessage($isOwner)
    {
        $message = "Kaffah Admin Bot\n\n"
            . "/po — Input PO Jahit\n"
            . "/batal — Batalkan proses input\n"
            . "/menu — Tampilkan menu";

        if ($isOwner) {
            $message .= "\n\nPengelolaan admin (Owner):\n"
                . "/admin — Daftar admin\n"
                . "/setujui ID — Setujui pendaftaran\n"
                . "/tolak ID — Tolak pendaftaran\n"
                . "/nonaktifkan ID — Cabut akses\n"
                . "/aktifkan ID — Aktifkan kembali";
        }

        return $message;
    }

    private function formatAdmin(array $sender)
    {
        return trim(($sender['first_name'] ?? '') . ' ' . ($sender['last_name'] ?? ''))
            . (empty($sender['username']) ? '' : ' (@' . $sender['username'] . ')');
    }

    private function notifyOwner($message)
    {
        $ownerId = (int) config('services.telegram.owner_id');

        if ($ownerId > 0) {
            $this->sendMessage($ownerId, $message);
        }
    }

    private function notifyUser($telegramUserId, $message)
    {
        $this->sendMessage($telegramUserId, $message);
    }

    private function sendMessage($chatId, $message)
    {
        try {
            $client = new Client([
                'base_uri' => 'https://api.telegram.org/',
                'timeout' => 10,
                'connect_timeout' => 5,
            ]);

            $client->post('bot' . config('services.telegram.bot_token') . '/sendMessage', [
                'json' => [
                    'chat_id' => $chatId,
                    'text' => $message,
                ],
            ]);
        } catch (\Throwable $exception) {
            Log::error('Telegram sendMessage failed: ' . $exception->getMessage());
        }
    }
}
