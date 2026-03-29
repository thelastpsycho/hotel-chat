'use client';

import { useEffect, useState } from 'react';

interface NotificationOptions {
  title: string;
  body: string;
  tag?: string;
  requireInteraction?: boolean;
  data?: any;
}

export function useNotifications() {
  const [permission, setPermission] = useState<NotificationPermission>('default');
  const [supported, setSupported] = useState(false);

  useEffect(() => {
    // Check if notifications are supported
    setSupported('Notification' in window);

    // Get current permission
    if ('Notification' in window) {
      setPermission(Notification.permission);

      // Register service worker
      if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/sw.js').catch((err) => {
          console.error('Service worker registration failed:', err);
        });
      }
    }
  }, []);

  const requestPermission = async (): Promise<boolean> => {
    if (!supported) return false;

    const result = await Notification.requestPermission();
    setPermission(result);
    return result === 'granted';
  };

  const showNotification = (options: NotificationOptions) => {
    if (permission !== 'granted') return;

    // Try to show via service worker first (for background support)
    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.ready.then((registration) => {
        registration.showNotification(options.title, {
          body: options.body,
          icon: '/icon-192.png',
          badge: '/badge-72.png',
          tag: options.tag || 'hotel-notification',
          requireInteraction: options.requireInteraction || false,
          data: options.data || {},
        } as any);
      });
    } else {
      // Fallback to regular notification API
      new Notification(options.title, {
        body: options.body,
        icon: '/icon-192.png',
        tag: options.tag,
        requireInteraction: options.requireInteraction,
      });
    }

    // Play notification sound
    playNotificationSound();
  };

  const playNotificationSound = () => {
    const audio = new Audio('/sounds/notification.mp3');
    audio.volume = 0.5;
    audio.play().catch((err) => {
      console.error('Failed to play notification sound:', err);
    });
  };

  const showAssignmentNotification = (staffName: string, roomNumber: string, department: string, isUrgent?: boolean) => {
    const urgencyIndicator = isUrgent ? ' 🔴 Urgent' : '';
    showNotification({
      title: `🔔 New Assignment${urgencyIndicator}`,
      body: `Room ${roomNumber} - ${department} request`,
      tag: `assignment-${Date.now()}`,
      requireInteraction: true,
      data: { type: 'assignment', roomNumber, department, isUrgent },
    });
  };

  const showStatusChangeNotification = (roomNumber: string, status: string) => {
    showNotification({
      title: '📋 Request Updated',
      body: `Room ${roomNumber} request is now ${status.replace('_', ' ')}`,
      tag: `status-${Date.now()}`,
      requireInteraction: false,
      data: { type: 'status', roomNumber, status },
    });
  };

  const showNewMessageNotification = (roomNumber: string, message: string) => {
    showNotification({
      title: `💬 Room ${roomNumber}`,
      body: message.substring(0, 100) + (message.length > 100 ? '...' : ''),
      tag: `message-${roomNumber}`,
      requireInteraction: false,
      data: { type: 'message', roomNumber },
    });
  };

  return {
    supported,
    permission,
    requestPermission,
    showNotification,
    showAssignmentNotification,
    showStatusChangeNotification,
    showNewMessageNotification,
  };
}
