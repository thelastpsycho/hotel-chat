<?php

namespace App\Services\Telegram;

use App\Models\ServiceRequest;
use App\Models\StaffNotificationPreference;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramBotService
{
    private string $botToken;
    private string $apiUrl;

    public function __construct()
    {
        $this->botToken = config('services.telegram.bot_token');
        $this->apiUrl = "https://api.telegram.org/bot{$this->botToken}";
    }

    /**
     * Send notification to a staff member about a service request.
     */
    public function sendServiceRequestNotification(User $staff, ServiceRequest $request, string $eventType): bool
    {
        $preferences = $staff->notificationPreferences;

        if (!$preferences || !$preferences->telegram_enabled) {
            return false;
        }

        if (!$preferences->isEventEnabled($eventType)) {
            return false;
        }

        if (empty($staff->telegram_id)) {
            return false;
        }

        $message = $this->formatServiceRequestMessage($request, $eventType);
        $keyboard = $this->buildInlineKeyboard($request);

        return $this->sendMessage($staff->telegram_id, $message, $keyboard);
    }

    /**
     * Generate a verification code for Telegram account linking.
     */
    public function generateVerificationCode(User $user): string
    {
        $code = strtoupper(substr(md5($user->id . now()), 0, 6));

        // Store in cache with 15 minute expiry (D-05: time-limited codes)
        cache()->put("telegram_verification_{$code}", $user->id, now()->addMinutes(15));

        return $code;
    }

    /**
     * Verify a Telegram verification code and link account.
     */
    public function verifyAndLinkAccount(string $code, string $telegramId): bool
    {
        $userId = cache()->get("telegram_verification_{$code}");

        if (!$userId) {
            return false;
        }

        $user = User::find($userId);
        if (!$user) {
            return false;
        }

        $user->update(['telegram_id' => $telegramId]);

        // Create notification preferences with defaults
        if (!$user->notificationPreferences) {
            $user->notificationPreferences()->create([
                'telegram_enabled' => true,
                'browser_push_enabled' => true,
                'event_preferences' => StaffNotificationPreference::getDefaultEventPreferences(),
            ]);
        }

        cache()->forget("telegram_verification_{$code}");

        return true;
    }

    /**
     * Format service request message for Telegram (D-08: HTML formatting).
     */
    private function formatServiceRequestMessage(ServiceRequest $request, string $eventType): string
    {
        $roomNumber = htmlspecialchars($request->room->room_number);
        $department = htmlspecialchars($request->department->name);
        $status = $request->getStatusLabel();
        $urgency = $request->is_urgent ? '🔴 Urgent' : 'Normal';

        // Guest message preview (D-06: 100 characters)
        $guestMessage = '';
        if ($request->message) {
            $preview = substr($request->message->content, 0, 100);
            $guestMessage = '<i>' . htmlspecialchars($preview) . '</i>';
            if (strlen($request->message->content) > 100) {
                $guestMessage .= '...';
            }
        }

        $emoji = match($eventType) {
            'new_assignment' => '🔔',
            'status_change' => '📋',
            'new_message' => '💬',
            default => '📌',
        };

        $message = "<b>{$emoji} {$eventType === 'new_assignment' ? 'New Assignment' : 'Request Updated'}</b>\n\n";
        $message .= "<b>Room:</b> {$roomNumber}\n";
        $message .= "<b>Department:</b> {$department}\n";
        $message .= "<b>Status:</b> {$status}\n";
        $message .= "<b>Urgency:</b> {$urgency}\n";

        if ($guestMessage) {
            $message .= "\n<b>Guest message:</b>\n{$guestMessage}";
        }

        return $message;
    }

    /**
     * Build inline keyboard for actions (D-07: Mark in Progress button).
     */
    private function buildInlineKeyboard(ServiceRequest $request): array
    {
        $dashboardUrl = config('app.url') . "/dashboard?request={$request->id}";

        return [
            'inline_keyboard' => [
                [
                    ['text' => '✅ Mark in Progress', 'callback_data' => "mark_in_progress_{$request->id}"],
                ],
                [
                    ['text' => '📊 View Details', 'url' => $dashboardUrl],
                ],
            ],
        ];
    }

    /**
     * Send message to Telegram chat.
     */
    private function sendMessage(string $chatId, string $text, array $replyMarkup = null): bool
    {
        try {
            $payload = [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'HTML',
                'disable_web_page_preview' => true,
            ];

            if ($replyMarkup) {
                $payload['reply_markup'] = json_encode($replyMarkup);
            }

            $response = Http::post("{$this->apiUrl}/sendMessage", $payload);

            if ($response->successful()) {
                return true;
            }

            Log::error('Telegram API error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return false;
        } catch (\Exception $e) {
            Log::error('Telegram send failed', [
                'error' => $e->getMessage(),
                'chat_id' => $chatId,
            ]);

            return false;
        }
    }

    /**
     * Handle callback query from inline keyboard button.
     */
    public function handleCallbackQuery(string $callbackQueryId, string $callbackData): bool
    {
        // Parse callback data like "mark_in_progress_{request_id}"
        if (!str_starts_with($callbackData, 'mark_in_progress_')) {
            return false;
        }

        $requestId = substr($callbackData, strlen('mark_in_progress_'));

        $request = ServiceRequest::find($requestId);
        if (!$request || $request->status !== 'pending') {
            return false;
        }

        $request->updateStatus('in_progress');

        // Answer callback query
        $this->answerCallbackQuery($callbackQueryId, 'Request marked as in progress');

        return true;
    }

    /**
     * Answer callback query.
     */
    private function answerCallbackQuery(string $callbackQueryId, string $text = ''): bool
    {
        try {
            Http::post("{$this->apiUrl}/answerCallbackQuery", [
                'callback_query_id' => $callbackQueryId,
                'text' => $text,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Telegram answer callback failed', [
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
