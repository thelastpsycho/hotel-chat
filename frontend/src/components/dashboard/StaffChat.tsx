'use client';

import { useState, useEffect, useRef } from 'react';
import { formatDistanceToNow } from 'date-fns';
import { Message } from '@hotel-system/types';

interface StaffChatProps {
  conversationId: string;
}

export default function StaffChat({ conversationId }: StaffChatProps) {
  const [messages, setMessages] = useState<Message[]>([]);
  const [newMessage, setNewMessage] = useState('');
  const [isLoading, setIsLoading] = useState(false);
  const messagesEndRef = useRef<HTMLDivElement>(null);
  const inputRef = useRef<HTMLInputElement>(null);

  const scrollToBottom = () => {
    messagesEndRef.current?.scrollIntoView({ behavior: 'smooth' });
  };

  useEffect(() => {
    scrollToBottom();
  }, [messages]);

  useEffect(() => {
    async function fetchMessages() {
      setIsLoading(true);
      try {
        const token = localStorage.getItem('token');
        const res = await fetch(`/api/v1/chat/conversations/${conversationId}/messages`, {
          headers: { Authorization: `Bearer ${token}` },
        });
        if (res.ok) {
          const data = await res.json();
          setMessages(data.data);
        }
      } catch (error) {
        console.error('Failed to fetch messages:', error);
      } finally {
        setIsLoading(false);
      }
    }

    if (conversationId) fetchMessages();
  }, [conversationId]);

  const sendMessage = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!newMessage.trim()) return;

    const content = newMessage;
    setNewMessage('');
    inputRef.current?.focus();

    try {
      const token = localStorage.getItem('token');
      const res = await fetch('/api/v1/chat/messages', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token}`,
        },
        body: JSON.stringify({
          conversation_id: conversationId,
          content,
          sender_type: 'staff',
        }),
      });

      if (res.ok) {
        const data = await res.json();
        setMessages(prev => [...prev, data.data]);
      }
    } catch (error) {
      console.error('Failed to send message:', error);
    }
  };

  const getSenderName = (message: Message) => {
    if (message.sender_type === 'guest') return 'Guest';
    if (message.sender_type === 'ai') return 'AI Assistant';
    return message.sender?.name || 'Staff';
  };

  const getSenderBadge = (message: Message) => {
    if (message.sender_type === 'guest') return null;
    if (message.sender_type === 'ai') {
      return <span className="text-xs text-purple-600 dark:text-purple-400">AI Assistant</span>;
    }
    // Staff messages show as "Staff (Department)" for transparency
    const dept = message.sender?.department_access?.[0];
    const deptNames: Record<string, string> = {
      housekeeping: 'Housekeeping',
      engineering: 'Maintenance',
      food_beverage: 'Food & Beverage',
      front_desk: 'Front Desk',
      concierge: 'Concierge',
      general: 'General',
    };
    const deptName = dept ? deptNames[dept] || dept : null;
    return (
      <span className="text-xs text-blue-600 dark:text-blue-400">
        Staff {deptName && `(${deptName})`}
      </span>
    );
  };

  return (
    <div className="flex flex-col h-full">
      {/* Messages */}
      <div className="flex-1 overflow-y-auto p-4 space-y-3 min-h-[300px] max-h-[400px]">
        {isLoading ? (
          <div className="flex justify-center items-center h-full">
            <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500" />
          </div>
        ) : messages.length === 0 ? (
          <div className="flex items-center justify-center h-full text-gray-500 dark:text-gray-400 text-sm">
            <p>No messages yet</p>
          </div>
        ) : (
          messages.map((message) => (
            <div
              key={message.id}
              className={`flex flex-col ${message.sender_type === 'staff' ? 'items-start' : 'items-end'}`}
            >
              <div className="flex items-baseline gap-2 mb-1">
                <span className="text-xs font-medium text-gray-900 dark:text-white">
                  {getSenderName(message)}
                </span>
                {getSenderBadge(message)}
                <span className="text-xs text-gray-500 dark:text-gray-400">
                  {formatDistanceToNow(new Date(message.created_at), { addSuffix: true })}
                </span>
              </div>
              <div className={`
                max-w-[80%] rounded-2xl px-4 py-2
                ${message.sender_type === 'staff'
                  ? 'bg-blue-600 text-white rounded-tl-none'
                  : message.sender_type === 'ai'
                  ? 'bg-purple-100 dark:bg-purple-900/30 text-gray-900 dark:text-white rounded-tl-none'
                  : 'bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-white rounded-tr-none'
                }
              `}>
                <p className="text-sm whitespace-pre-wrap">{message.content}</p>
              </div>
            </div>
          ))
        )}
        <div ref={messagesEndRef} />
      </div>

      {/* Input */}
      <form onSubmit={sendMessage} className="p-4 border-t border-gray-200 dark:border-gray-700">
        <div className="flex gap-2">
          <input
            ref={inputRef}
            type="text"
            value={newMessage}
            onChange={(e) => setNewMessage(e.target.value)}
            placeholder="Type a response..."
            className="flex-1 px-4 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400"
          />
          <button
            type="submit"
            disabled={!newMessage.trim()}
            className="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed"
          >
            Send
          </button>
        </div>
      </form>
    </div>
  );
}
