<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\StaffNotificationPreference;
use App\Models\User;
use App\Services\Telegram\TelegramBotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SettingsController extends Controller
{
    private TelegramBotService $telegramBotService;

    public function __construct(TelegramBotService $telegramBotService)
    {
        $this->telegramBotService = $telegramBotService;
    }

    /**
     * GET /api/v1/settings/hotel
     * Get hotel settings
     */
    public function getHotelSettings(Request $request): JsonResponse
    {
        $hotel = $request->user()->hotel;

        $settings = $hotel->settings ?? [];

        return response()->json([
            'data' => [
                'hotel' => $hotel,
                'settings' => $settings,
            ],
        ], 200);
    }

    /**
     * PUT /api/v1/settings/hotel
     * Update hotel settings (D-16: branding, notification defaults, operating hours)
     */
    public function updateHotelSettings(Request $request): JsonResponse
    {
        $user = $request->user();

        // Only admins and managers can update hotel settings
        if (!in_array($user->role, ['admin', 'manager'])) {
            return response()->json([
                'error' => 'Unauthorized. Only admins and managers can update hotel settings.',
            ], 403);
        }

        $hotel = $user->hotel;

        $validated = $request->validate([
            'settings.branding.logo_url' => 'nullable|url',
            'settings.branding.primary_color' => 'nullable|string|max:7',
            'settings.branding.widget_color' => 'nullable|string|max:7',
            'settings.notifications.default_browser_push' => 'nullable|boolean',
            'settings.notifications.default_telegram' => 'nullable|boolean',
            'settings.operating_hours' => 'nullable|array',
        ]);

        $currentSettings = $hotel->settings ?? [];
        $newSettings = array_merge($currentSettings, $validated['settings'] ?? []);

        $hotel->update(['settings' => $newSettings]);

        return response()->json([
            'data' => [
                'hotel' => $hotel,
                'settings' => $newSettings,
            ],
        ], 200);
    }

    /**
     * GET /api/v1/settings/staff/{id}
     * Get staff member settings
     */
    public function getStaffSettings(Request $request, string $id): JsonResponse
    {
        $currentUser = $request->user();

        // Only admins, managers, or the staff member themselves can view
        if (!in_array($currentUser->role, ['admin', 'manager']) && $currentUser->id !== $id) {
            return response()->json([
                'error' => 'Unauthorized.',
            ], 403);
        }

        $staff = User::findOrFail($id);

        // Ensure same hotel
        if ($staff->hotel_id !== $currentUser->hotel_id) {
            return response()->json([
                'error' => 'Staff member not found.',
            ], 404);
        }

        $preferences = $staff->notificationPreferences ?? $staff->notificationPreferences()->create([
            'browser_push_enabled' => true,
            'telegram_enabled' => false,
            'event_preferences' => StaffNotificationPreference::getDefaultEventPreferences(),
        ]);

        return response()->json([
            'data' => [
                'staff' => $staff,
                'preferences' => $preferences,
            ],
        ], 200);
    }

    /**
     * PUT /api/v1/settings/staff/{id}
     * Update staff notification preferences
     */
    public function updateStaffSettings(Request $request, string $id): JsonResponse
    {
        $currentUser = $request->user();

        // Only the staff member themselves can update their preferences
        if ($currentUser->id !== $id) {
            return response()->json([
                'error' => 'Unauthorized. You can only update your own settings.',
            ], 403);
        }

        $validated = $request->validate([
            'browser_push_enabled' => 'nullable|boolean',
            'telegram_enabled' => 'nullable|boolean',
            'event_preferences' => 'nullable|array',
        ]);

        $preferences = $currentUser->notificationPreferences ?? $currentUser->notificationPreferences()->create([
            'browser_push_enabled' => true,
            'telegram_enabled' => false,
            'event_preferences' => StaffNotificationPreference::getDefaultEventPreferences(),
        ]);

        $preferences->update($validated);

        return response()->json([
            'data' => $preferences,
        ], 200);
    }

    /**
     * POST /api/v1/settings/telegram/generate-code
     * Generate Telegram verification code for account linking (D-05)
     */
    public function generateTelegramCode(Request $request): JsonResponse
    {
        $user = $request->user();

        $code = $this->telegramBotService->generateVerificationCode($user);

        return response()->json([
            'data' => [
                'code' => $code,
                'bot_username' => config('services.telegram.bot_username'),
                'expires_in' => 900, // 15 minutes
            ],
        ], 200);
    }

    /**
     * GET /api/v1/settings/audit-logs
     * Get audit logs with simple filters (D-20: date range, user, action, model type)
     */
    public function getAuditLogs(Request $request): JsonResponse
    {
        $user = $request->user();

        // Only admins and managers can view audit logs
        if (!in_array($user->role, ['admin', 'manager'])) {
            return response()->json([
                'error' => 'Unauthorized. Only admins and managers can view audit logs.',
            ], 403);
        }

        $query = $user->hotel->auditLogs();

        // Apply filters
        if ($request->query('start_date') && $request->query('end_date')) {
            $query->dateRange($request->query('start_date'), $request->query('end_date'));
        }

        if ($request->query('action')) {
            $query->action($request->query('action'));
        }

        if ($request->query('model')) {
            $query->forModel($request->query('model'));
        }

        if ($request->query('user_id')) {
            $query->byUser($request->query('user_id'));
        }

        $logs = $query->orderBy('created_at', 'desc')
            ->paginate($request->query('per_page', 50));

        return response()->json([
            'data' => $logs,
        ], 200);
    }
}
