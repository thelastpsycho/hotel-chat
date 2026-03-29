'use client';

import { useEffect, useState } from 'react';
import { useParams, useRouter } from 'next/navigation';
import { ChatContainer } from '@/components/chat/ChatContainer';
import { Loader2, AlertCircle } from 'lucide-react';
import { chatApi } from '@/lib/api/chat';
import type { Conversation, Room, Message } from '@hotel-system/types';

type ChatData = {
  conversation: Conversation;
  room: Room & { hotel: { name: string } };
  messages: Message[];
};

export default function ChatPage() {
  const params = useParams();
  const router = useRouter();
  const qrCode = params.qrCode as string;

  const [data, setData] = useState<ChatData | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    async function loadChat() {
      try {
        setLoading(true);
        setError(null);
        const chatData = await chatApi.getByQR(qrCode);
        setData(chatData);
      } catch (err: any) {
        console.error('Failed to load chat:', err);
        setError(err.response?.data?.error || 'Failed to load chat. Please check your QR code.');
      } finally {
        setLoading(false);
      }
    }

    if (qrCode) {
      loadChat();
    }
  }, [qrCode]);

  if (loading) {
    return (
      <div className="min-h-screen flex items-center justify-center bg-gray-50 dark:bg-gray-900">
        <div className="text-center">
          <Loader2 className="w-12 h-12 animate-spin text-blue-600 mx-auto mb-4" />
          <p className="text-gray-600 dark:text-gray-400">Loading chat...</p>
        </div>
      </div>
    );
  }

  if (error || !data) {
    return (
      <div className="min-h-screen flex items-center justify-center bg-gray-50 dark:bg-gray-900 p-4">
        <div className="text-center max-w-md">
          <AlertCircle className="w-16 h-16 text-red-500 mx-auto mb-4" />
          <h1 className="text-2xl font-bold text-gray-900 dark:text-white mb-2">
            Unable to Load Chat
          </h1>
          <p className="text-gray-600 dark:text-gray-400 mb-6">
            {error || 'The QR code may be invalid or the room is inactive.'}
          </p>
          <button
            onClick={() => router.push('/')}
            className="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors"
          >
            Go Home
          </button>
        </div>
      </div>
    );
  }

  return (
    <div className="h-screen">
      {/* Header with hotel name */}
      <div className="bg-blue-600 text-white px-4 py-4 shadow-md">
        <div className="flex items-center justify-between">
          <div>
            <h1 className="text-lg font-semibold">{data.room.hotel.name}</h1>
            <p className="text-sm text-blue-100">Room {data.room.room_number}</p>
          </div>
        </div>
      </div>

      {/* Chat container */}
      <div className="h-[calc(100vh-64px)]">
        <ChatContainer
          conversation={data.conversation}
          room={data.room}
          initialMessages={data.messages}
          guestMode={true}
        />
      </div>
    </div>
  );
}
