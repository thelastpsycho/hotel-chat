'use client';

import { useEffect, useRef, useState, useCallback } from 'react';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

interface UseWebSocketOptions {
  channels: string[];
  enableLogging?: boolean;
}

interface WebSocketState {
  isConnected: boolean;
  connectionStatus: 'disconnected' | 'connecting' | 'connected' | 'error';
  error: Error | null;
}

export function useWebSocket({ channels, enableLogging = false }: UseWebSocketOptions) {
  const [state, setState] = useState<WebSocketState>({
    isConnected: false,
    connectionStatus: 'disconnected',
    error: null,
  });

  const echoRef = useRef<any | null>(null);
  const reconnectTimeoutRef = useRef<NodeJS.Timeout | null>(null);
  const reconnectAttemptsRef = useRef(0);

  const disconnect = useCallback(() => {
    if (echoRef.current) {
      echoRef.current.disconnect();
      echoRef.current = null;
    }
    if (reconnectTimeoutRef.current) {
      clearTimeout(reconnectTimeoutRef.current);
      reconnectTimeoutRef.current = null;
    }
    setState({
      isConnected: false,
      connectionStatus: 'disconnected',
      error: null,
    });
    reconnectAttemptsRef.current = 0;
  }, []);

  const connect = useCallback(() => {
    const token = typeof window !== 'undefined' ? localStorage.getItem('token') : null;
    if (!token) {
      setState(prev => ({
        ...prev,
        connectionStatus: 'error',
        error: new Error('No authentication token found'),
      }));
      return;
    }

    setState(prev => ({ ...prev, connectionStatus: 'connecting', error: null }));

    try {
      // Configure Pusher
      (window as any).Pusher = Pusher;

      // Create Echo instance
      const echo = new Echo<any>({
        broadcaster: 'pusher',
        key: process.env.NEXT_PUBLIC_PUSHER_APP_KEY || 'hotel-chat-key',
        wsHost: process.env.NEXT_PUBLIC_WEBSOCKET_HOST || window.location.hostname,
        wsPort: parseInt(process.env.NEXT_PUBLIC_WEBSOCKET_PORT || '6001'),
        wssPort: parseInt(process.env.NEXT_PUBLIC_WEBSOCKET_PORT || '6001'),
        forceTLS: window.location.protocol === 'https:',
        enabledTransports: ['ws', 'wss'],
        disableStats: true,
        authEndpoint: `${process.env.NEXT_PUBLIC_API_URL || '/api'}/v1/broadcasting/auth`,
        auth: {
          headers: {
            Authorization: `Bearer ${token}`,
          },
        },
      });

      echoRef.current = echo;

      // Connection success handler
      echo.connector.pusher.connection.bind('connected', () => {
        setState({
          isConnected: true,
          connectionStatus: 'connected',
          error: null,
        });
        reconnectAttemptsRef.current = 0;
        if (enableLogging) console.log('[WebSocket] Connected');
      });

      // Connection error handler
      echo.connector.pusher.connection.bind('error', (err: any) => {
        setState(prev => ({
          ...prev,
          connectionStatus: 'error',
          error: err,
        }));
        if (enableLogging) console.error('[WebSocket] Connection error:', err);
      });

      // Disconnect handler with exponential backoff reconnection
      echo.connector.pusher.connection.bind('disconnected', () => {
        setState(prev => ({
          ...prev,
          isConnected: false,
          connectionStatus: 'disconnected',
        }));

        // Exponential backoff reconnection
        const delay = Math.min(1000 * Math.pow(2, reconnectAttemptsRef.current), 30000);
        reconnectAttemptsRef.current++;

        if (enableLogging) {
          console.log(`[WebSocket] Disconnected. Reconnecting in ${delay}ms... (attempt ${reconnectAttemptsRef.current})`);
        }

        reconnectTimeoutRef.current = setTimeout(() => {
          disconnect();
          connect();
        }, delay);
      });

      // Subscribe to channels
      channels.forEach(channelName => {
        const channel = echo.private(channelName);

        // Listen for all events on this channel
        channel.listen('.*', (e: any) => {
          if (enableLogging) console.log(`[WebSocket] Event on ${channelName}:`, e);

          // Dispatch custom event for component-level handling
          window.dispatchEvent(new CustomEvent('ws-event', {
            detail: {
              channel: channelName,
              type: e.event || Object.keys(e)[0],
              data: e.data || e,
            },
          }));
        });
      });

    } catch (error) {
      setState({
        isConnected: false,
        connectionStatus: 'error',
        error: error as Error,
      });
      if (enableLogging) console.error('[WebSocket] Setup error:', error);
    }
  }, [channels, enableLogging, disconnect]);

  // Connect on mount and when channels change
  useEffect(() => {
    connect();

    return () => {
      disconnect();
    };
  }, [channels.length]); // Only reconnect when channel count changes, not array reference

  return {
    ...state,
    reconnect: connect,
    disconnect,
  };
}
