'use client';

import { useState, useEffect, useRef } from 'react';
import { MessageSquare, X } from 'lucide-react';
import { ChatContainer } from '../chat/ChatContainer';
import type { Conversation, Room } from '@hotel-system/types';

interface ChatWidgetProps {
  roomQrCode: string;
  hotelName?: string;
  primaryColor?: string;
  position?: 'bottom-right' | 'bottom-left';
}

export function ChatWidget({
  roomQrCode,
  hotelName,
  primaryColor = '#1e40af',
  position = 'bottom-right',
}: ChatWidgetProps) {
  const [isOpen, setIsOpen] = useState(false);
  const [data, setData] = useState<{
    conversation: Conversation;
    room: Room & { hotel: { name: string } };
    messages: any[];
  } | null>(null);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);
  const [unreadCount, setUnreadCount] = useState(0);
  const widgetRef = useRef<HTMLDivElement>(null);

  // Load chat data when widget opens
  useEffect(() => {
    if (isOpen && !data) {
      loadChat();
    }
  }, [isOpen]);

  const loadChat = async () => {
    try {
      setLoading(true);
      setError(null);
      const response = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/api/v1/chat/room/${roomQrCode}`);
      if (!response.ok) {
        throw new Error('Failed to load chat');
      }
      const chatData = await response.json();
      setData(chatData.data);
      setUnreadCount(0);
    } catch (err: any) {
      console.error('Failed to load chat:', err);
      setError('Unable to load chat. Please try again.');
    } finally {
      setLoading(false);
    }
  };

  const positionClass = position === 'bottom-right' ? 'bottom-4 right-4' : 'bottom-4 left-4';

  // Apply custom color
  useEffect(() => {
    if (isOpen && primaryColor) {
      document.documentElement.style.setProperty('--widget-primary', primaryColor);
    }
  }, [isOpen, primaryColor]);

  return (
    <>
      {/* Chat Button */}
      {!isOpen && (
        <button
          onClick={() => setIsOpen(true)}
          className={`fixed ${positionClass} z-50 flex items-center gap-2 bg-[#1e40af] hover:bg-[#1e3a8a] text-white px-4 py-3 rounded-full shadow-lg transition-all hover:scale-105`}
          style={{ backgroundColor: primaryColor }}
        >
          <MessageSquare className="w-5 h-5" />
          <span className="font-medium">Chat with us</span>
          {unreadCount > 0 && (
            <span className="absolute -top-1 -right-1 bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">
              {unreadCount}
            </span>
          )}
        </button>
      )}

      {/* Chat Widget Window */}
      {isOpen && (
        <div
          ref={widgetRef}
          className={`fixed ${positionClass} z-50 w-[calc(100vw-2rem)] sm:w-96 h-[600px] max-h-[80vh] bg-white dark:bg-gray-900 rounded-2xl shadow-2xl flex flex-col overflow-hidden border border-gray-200 dark:border-gray-700`}
        >
          {/* Header */}
          <div
            className="flex items-center justify-between px-4 py-3 text-white"
            style={{ backgroundColor: primaryColor }}
          >
            <div className="flex items-center gap-2">
              <MessageSquare className="w-5 h-5" />
              <div>
                <h3 className="font-semibold">{hotelName || 'Chat with us'}</h3>
                {data && (
                  <p className="text-xs opacity-80">Room {data.room.room_number}</p>
                )}
              </div>
            </div>
            <button
              onClick={() => setIsOpen(false)}
              className="p-1 hover:bg-white/20 rounded-lg transition-colors"
            >
              <X className="w-5 h-5" />
            </button>
          </div>

          {/* Content */}
          <div className="flex-1 overflow-hidden">
            {loading ? (
              <div className="h-full flex items-center justify-center">
                <div className="text-center">
                  <div className="w-8 h-8 border-4 border-gray-200 border-t-blue-600 rounded-full animate-spin mx-auto mb-2" />
                  <p className="text-sm text-gray-500">Loading...</p>
                </div>
              </div>
            ) : error ? (
              <div className="h-full flex items-center justify-center p-4">
                <div className="text-center">
                  <p className="text-red-500 mb-4">{error}</p>
                  <button
                    onClick={loadChat}
                    className="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm"
                  >
                    Retry
                  </button>
                </div>
              </div>
            ) : data ? (
              <ChatContainer
                conversation={data.conversation}
                room={data.room}
                initialMessages={data.messages}
                guestMode={true}
              />
            ) : null}
          </div>
        </div>
      )}
    </>
  );
}
