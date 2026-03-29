'use client';

import { useState, useEffect, useRef } from 'react';
import { Message, Conversation, Room, ServiceRequest } from '@hotel-system/types';
import { MessageList } from './MessageList';
import { ChatInput } from './ChatInput';
import { QuickActions, QuickAction } from './QuickActions';
import { chatApi } from '@/lib/api/chat';

interface ChatContainerProps {
  conversation: Conversation;
  room: Room & { hotel: { name: string } };
  initialMessages: Message[];
  guestMode?: boolean;
}

export function ChatContainer({
  conversation,
  room,
  initialMessages,
  guestMode = true,
}: ChatContainerProps) {
  const [messages, setMessages] = useState<Message[]>(initialMessages);
  const [serviceRequests, setServiceRequests] = useState<ServiceRequest[]>([]);
  const [isSending, setIsSending] = useState(false);
  const messagesEndRef = useRef<HTMLDivElement>(null);

  const scrollToBottom = () => {
    messagesEndRef.current?.scrollIntoView({ behavior: 'smooth' });
  };

  useEffect(() => {
    scrollToBottom();
  }, [messages, serviceRequests]);

  const handleSendMessage = async (content: string) => {
    if (!content.trim() || isSending) return;

    // Optimistically add user message
    const tempMessage: Message = {
      id: `temp-${Date.now()}`,
      conversation_id: conversation.id,
      room_id: room.id,
      hotel_id: room.hotel_id,
      sender_type: 'guest',
      sender_id: null,
      content,
      is_ai_generated: false,
      ai_confidence: null,
      created_at: new Date().toISOString(),
      updated_at: new Date().toISOString(),
    };

    setMessages((prev) => [...prev, tempMessage]);
    setIsSending(true);

    try {
      const response = await chatApi.sendMessage({
        conversation_id: conversation.id,
        content,
        sender_type: 'guest',
      });

      // Replace temp message with real one
      setMessages((prev) =>
        prev.map((msg) =>
          msg.id === tempMessage.id ? response.message : msg
        )
      );

      // Add AI response if present
      if (response.ai_response) {
        setMessages((prev) => [...prev, response.ai_response!.message]);
      }
    } catch (error) {
      console.error('Failed to send message:', error);
      // Remove temp message on error
      setMessages((prev) => prev.filter((msg) => msg.id !== tempMessage.id));
    } finally {
      setIsSending(false);
    }
  };

  const handleQuickAction = async (action: QuickAction) => {
    // Pre-fill the input with the action description
    const prompt = action.description;

    // For "Other" action, let user type their own message
    if (action.id === 'other') {
      // Focus input without pre-filling
      return;
    }

    // Send the quick action as a message
    await handleSendMessage(`I need ${prompt.toLowerCase()}`);
  };

  const greeting = `Welcome to ${room.hotel.name}! I'm your virtual assistant. How can I help you today?`;

  return (
    <div className="flex flex-col h-full bg-white dark:bg-gray-900">
      <QuickActions onSelectAction={handleQuickAction} disabled={isSending} />
      <MessageList
        messages={messages}
        serviceRequests={serviceRequests}
        greeting={messages.length === 0 ? greeting : undefined}
      />
      <div ref={messagesEndRef} />
      <ChatInput
        onSend={handleSendMessage}
        disabled={isSending}
        placeholder={isSending ? 'Sending...' : 'Type your message...'}
      />
    </div>
  );
}
