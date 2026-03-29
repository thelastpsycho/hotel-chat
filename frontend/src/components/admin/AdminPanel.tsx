'use client';

import { useState } from 'react';
import { useAuthStore } from '@/lib/zustand/authStore';
import HotelSettingsTab from './HotelSettingsTab';
import StaffManagementTab from './StaffManagementTab';
import NotificationPreferencesTab from './NotificationPreferencesTab';
import AuditLogsTab from './AuditLogsTab';

type AdminTab = 'settings' | 'staff' | 'notifications' | 'audit';

interface AdminPanelProps {
  hotelId: string;
}

export default function AdminPanel({ hotelId }: AdminPanelProps) {
  const { user } = useAuthStore();
  const [activeTab, setActiveTab] = useState<AdminTab>('settings');

  // Only admin and manager can access admin panel
  const canAccess = user?.role === 'admin' || user?.role === 'manager';

  if (!canAccess) {
    return (
      <div className="flex items-center justify-center h-full">
        <div className="text-center">
          <svg className="w-16 h-16 mx-auto text-gray-400 dark:text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
          </svg>
          <h3 className="text-lg font-medium text-gray-900 dark:text-white mb-2">
            Access Restricted
          </h3>
          <p className="text-gray-600 dark:text-gray-400">
            You don't have permission to access the admin panel.
          </p>
        </div>
      </div>
    );
  }

  const tabs = [
    { id: 'settings' as const, label: 'Hotel Settings', icon: '⚙️' },
    { id: 'staff' as const, label: 'Staff', icon: '👥' },
    { id: 'notifications' as const, label: 'Notifications', icon: '🔔' },
    { id: 'audit' as const, label: 'Audit Logs', icon: '📋' },
  ];

  return (
    <div className="h-full flex flex-col bg-gray-50 dark:bg-gray-900">
      {/* Header */}
      <header className="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-4 py-3">
        <h1 className="text-xl font-semibold text-gray-900 dark:text-white">
          Admin Panel
        </h1>
      </header>

      {/* Tabs */}
      <div className="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
        <nav className="flex gap-1 px-4 overflow-x-auto">
          {tabs.map((tab) => (
            <button
              key={tab.id}
              onClick={() => setActiveTab(tab.id)}
              className={`
                flex items-center gap-2 px-4 py-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap
                ${activeTab === tab.id
                  ? 'border-blue-600 text-blue-600 dark:text-blue-400'
                  : 'border-transparent text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:border-gray-300 dark:hover:border-gray-600'
                }
              `}
            >
              <span>{tab.icon}</span>
              <span>{tab.label}</span>
            </button>
          ))}
        </nav>
      </div>

      {/* Content */}
      <div className="flex-1 overflow-auto p-4">
        {activeTab === 'settings' && (
          <HotelSettingsTab hotelId={hotelId} />
        )}
        {activeTab === 'staff' && (
          <StaffManagementTab hotelId={hotelId} />
        )}
        {activeTab === 'notifications' && (
          <NotificationPreferencesTab />
        )}
        {activeTab === 'audit' && (
          <AuditLogsTab hotelId={hotelId} />
        )}
      </div>
    </div>
  );
}
