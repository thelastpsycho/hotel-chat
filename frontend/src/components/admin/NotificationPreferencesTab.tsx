'use client';

import { useEffect, useState } from 'react';
import { useAuthStore } from '@/lib/zustand/authStore';
import { StaffNotificationPreferences, UpdateStaffPreferencesRequest } from '@hotel-system/types';
import { toast } from 'sonner';

export default function NotificationPreferencesTab() {
  const { user } = useAuthStore();
  const [preferences, setPreferences] = useState<StaffNotificationPreferences | null>(null);
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [error, setError] = useState<string | null>(null);

  // Form state
  const [browserPushEnabled, setBrowserPushEnabled] = useState(true);
  const [telegramEnabled, setTelegramEnabled] = useState(false);
  const [newAssignment, setNewAssignment] = useState(true);
  const [statusChange, setStatusChange] = useState(true);
  const [newMessage, setNewMessage] = useState(false);
  const [escalation, setEscalation] = useState(true);

  useEffect(() => {
    if (user?.id) {
      fetchPreferences();
    }
  }, [user?.id]);

  const fetchPreferences = async () => {
    setLoading(true);
    setError(null);

    try {
      const response = await fetch(`/api/settings/staff/${user?.id}`, {
        headers: {
          Authorization: `Bearer ${localStorage.getItem('token')}`,
        },
      });

      if (!response.ok) {
        throw new Error('Failed to fetch notification preferences');
      }

      const result = await response.json();
      const data = result.data as StaffNotificationPreferences;

      setPreferences(data);
      setBrowserPushEnabled(data.browser_push_enabled);
      setTelegramEnabled(data.telegram_enabled);
      setNewAssignment(data.event_preferences.new_assignment ?? true);
      setStatusChange(data.event_preferences.status_change ?? true);
      setNewMessage(data.event_preferences.new_message ?? false);
      setEscalation(data.event_preferences.escalation ?? true);
    } catch (err) {
      setError(err instanceof Error ? err.message : 'An error occurred');
    } finally {
      setLoading(false);
    }
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setSaving(true);
    setError(null);

    const updateData: UpdateStaffPreferencesRequest = {
      browser_push_enabled: browserPushEnabled,
      telegram_enabled: telegramEnabled,
      event_preferences: {
        new_assignment: newAssignment,
        status_change: statusChange,
        new_message: newMessage,
        escalation: escalation,
      },
    };

    try {
      const response = await fetch(`/api/settings/staff/${user?.id}`, {
        method: 'PUT',
        headers: {
          'Content-Type': 'application/json',
          Authorization: `Bearer ${localStorage.getItem('token')}`,
        },
        body: JSON.stringify(updateData),
      });

      if (!response.ok) {
        throw new Error('Failed to update notification preferences');
      }

      toast.success('Notification preferences updated successfully');
    } catch (err) {
      setError(err instanceof Error ? err.message : 'An error occurred');
      toast.error('Failed to update preferences');
    } finally {
      setSaving(false);
    }
  };

  const handleGenerateTelegramCode = async () => {
    try {
      const response = await fetch('/api/settings/telegram/generate-code', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Authorization: `Bearer ${localStorage.getItem('token')}`,
        },
      });

      if (!response.ok) {
        throw new Error('Failed to generate verification code');
      }

      const result = await response.json();
      const { code, bot_username, expires_in } = result.data;

      toast.success(
        `Open Telegram and send ${code} to @${bot_username}`,
        { duration: 10000 }
      );
    } catch (err) {
      toast.error('Failed to generate verification code');
    }
  };

  if (loading) {
    return (
      <div className="flex items-center justify-center h-64">
        <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600" />
      </div>
    );
  }

  return (
    <div className="max-w-2xl mx-auto">
      <div className="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
        <h2 className="text-lg font-semibold text-gray-900 dark:text-white mb-6">
          Notification Preferences
        </h2>

        {error && (
          <div className="mb-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-3">
            <p className="text-sm text-red-600 dark:text-red-400">{error}</p>
          </div>
        )}

        <form onSubmit={handleSubmit} className="space-y-6">
          {/* Notification Channels */}
          <div>
            <h3 className="text-sm font-medium text-gray-700 dark:text-gray-300 mb-4">
              Notification Channels
            </h3>

            <div className="space-y-3">
              <label className="flex items-center justify-between cursor-pointer">
                <div className="flex items-center gap-3">
                  <div className="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                    🔔
                  </div>
                  <div>
                    <p className="text-sm font-medium text-gray-900 dark:text-white">Browser Push</p>
                    <p className="text-xs text-gray-500 dark:text-gray-400">
                      Receive notifications in your browser
                    </p>
                  </div>
                </div>
                <input
                  type="checkbox"
                  checked={browserPushEnabled}
                  onChange={(e) => setBrowserPushEnabled(e.target.checked)}
                  className="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                />
              </label>

              <label className="flex items-center justify-between cursor-pointer">
                <div className="flex items-center gap-3">
                  <div className="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                    ✈️
                  </div>
                  <div>
                    <p className="text-sm font-medium text-gray-900 dark:text-white">Telegram</p>
                    <p className="text-xs text-gray-500 dark:text-gray-400">
                      {preferences?.telegram_enabled ? 'Linked to Telegram' : 'Not linked'}
                    </p>
                  </div>
                </div>
                <div className="flex items-center gap-2">
                  {!preferences?.telegram_enabled && (
                    <button
                      type="button"
                      onClick={handleGenerateTelegramCode}
                      className="text-xs px-2 py-1 bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300 rounded hover:bg-blue-200 dark:hover:bg-blue-800 transition-colors"
                    >
                      Link Account
                    </button>
                  )}
                  <input
                    type="checkbox"
                    checked={telegramEnabled}
                    onChange={(e) => setTelegramEnabled(e.target.checked)}
                    disabled={!preferences?.telegram_enabled}
                    className="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
                  />
                </div>
              </label>
            </div>
          </div>

          {/* Event Preferences */}
          <div>
            <h3 className="text-sm font-medium text-gray-700 dark:text-gray-300 mb-4">
              Event Notifications
            </h3>

            <div className="space-y-3">
              <label className="flex items-center justify-between cursor-pointer">
                <div className="flex items-center gap-3">
                  <div className="w-8 h-8 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                    📋
                  </div>
                  <div>
                    <p className="text-sm font-medium text-gray-900 dark:text-white">New Assignment</p>
                    <p className="text-xs text-gray-500 dark:text-gray-400">
                      When a request is assigned to you
                    </p>
                  </div>
                </div>
                <input
                  type="checkbox"
                  checked={newAssignment}
                  onChange={(e) => setNewAssignment(e.target.checked)}
                  className="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                />
              </label>

              <label className="flex items-center justify-between cursor-pointer">
                <div className="flex items-center gap-3">
                  <div className="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center">
                    🔄
                  </div>
                  <div>
                    <p className="text-sm font-medium text-gray-900 dark:text-white">Status Changes</p>
                    <p className="text-xs text-gray-500 dark:text-gray-400">
                      When request status changes
                    </p>
                  </div>
                </div>
                <input
                  type="checkbox"
                  checked={statusChange}
                  onChange={(e) => setStatusChange(e.target.checked)}
                  className="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                />
              </label>

              <label className="flex items-center justify-between cursor-pointer">
                <div className="flex items-center gap-3">
                  <div className="w-8 h-8 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                    💬
                  </div>
                  <div>
                    <p className="text-sm font-medium text-gray-900 dark:text-white">New Messages</p>
                    <p className="text-xs text-gray-500 dark:text-gray-400">
                      When a guest sends a new message
                    </p>
                  </div>
                </div>
                <input
                  type="checkbox"
                  checked={newMessage}
                  onChange={(e) => setNewMessage(e.target.checked)}
                  className="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                />
              </label>

              <label className="flex items-center justify-between cursor-pointer">
                <div className="flex items-center gap-3">
                  <div className="w-8 h-8 rounded-lg bg-red-100 dark:bg-red-900/30 flex items-center justify-center">
                    ⚠️
                  </div>
                  <div>
                    <p className="text-sm font-medium text-gray-900 dark:text-white">Escalations</p>
                    <p className="text-xs text-gray-500 dark:text-gray-400">
                      When a request is escalated
                    </p>
                  </div>
                </div>
                <input
                  type="checkbox"
                  checked={escalation}
                  onChange={(e) => setEscalation(e.target.checked)}
                  className="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                />
              </label>
            </div>
          </div>

          {/* Submit Button */}
          <div className="flex justify-end">
            <button
              type="submit"
              disabled={saving}
              className="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg
                disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
            >
              {saving ? 'Saving...' : 'Save Preferences'}
            </button>
          </div>
        </form>
      </div>
    </div>
  );
}
