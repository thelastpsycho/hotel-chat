'use client';

import { Message, ServiceRequest } from '@hotel-system/types';
import { MessageBubble } from './MessageBubble';
import { ServiceRequestCard } from './ServiceRequestCard';

interface MessageListProps {
  messages: Message[];
  serviceRequests?: ServiceRequest[];
  greeting?: string;
}

export function MessageList({ messages, serviceRequests = [], greeting }: MessageListProps) {
  // Create a map of message_id to service request for quick lookup
  const requestMap = new Map<string, ServiceRequest>();
  serviceRequests.forEach((request) => {
    if (request.message_id) {
      requestMap.set(request.message_id, request);
    }
  });

  return (
    <div className="flex-1 overflow-y-auto px-4 py-6 space-y-4">
      {greeting && (
        <div className="flex justify-start">
          <div className="max-w-[80%] rounded-2xl rounded-tl-none bg-blue-50 dark:bg-blue-900/30 px-4 py-3">
            <p className="text-sm text-gray-800 dark:text-gray-200">{greeting}</p>
          </div>
        </div>
      )}
      {messages.map((message) => {
        const request = requestMap.get(message.id);

        return (
          <div key={message.id} className="space-y-2">
            <MessageBubble
              message={
                request
                  ? { ...message, service_request: request }
                  : message
              }
            />
            {request && (
              <ServiceRequestCard
                key={`request-${request.id}`}
                request={request}
              />
            )}
          </div>
        );
      })}
    </div>
  );
}
