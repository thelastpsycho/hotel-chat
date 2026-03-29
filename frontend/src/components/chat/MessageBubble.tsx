'use client';

import { Message } from '@hotel-system/types';
import { Bot, User, Package } from 'lucide-react';

interface MessageBubbleProps {
  message: Message;
}

export function MessageBubble({ message }: MessageBubbleProps) {
  const isGuest = message.sender_type === 'guest';
  const isAI = message.sender_type === 'ai';
  const hasRequest = !!message.service_request;
  const isUrgent = message.service_request?.is_urgent;

  const getStatusColor = (status: string) => {
    switch (status) {
      case 'pending':
        return 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400';
      case 'in_progress':
        return 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400';
      case 'completed':
        return 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400';
      default:
        return 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-400';
    }
  };

  return (
    <div className={`flex ${isGuest ? 'justify-end' : 'justify-start'}`}>
      <div
        className={`flex gap-2 max-w-[80%] ${isGuest ? 'flex-row-reverse' : 'flex-row'}`}
      >
        {!isGuest && (
          <div
            className={`flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center ${
              isAI
                ? 'bg-purple-100 dark:bg-purple-900/30'
                : 'bg-blue-100 dark:bg-blue-900/30'
            }`}
          >
            {isAI ? (
              <Bot className="w-4 h-4 text-purple-600 dark:text-purple-400" />
            ) : (
              <User className="w-4 h-4 text-blue-600 dark:text-blue-400" />
            )}
          </div>
        )}
        <div className="flex flex-col gap-1">
          <div
            className={`px-4 py-3 rounded-2xl ${
              isGuest
                ? 'bg-blue-600 text-white rounded-tr-none'
                : isAI
                  ? 'bg-purple-50 dark:bg-purple-900/30 text-gray-800 dark:text-gray-200 rounded-tl-none'
                  : 'bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-200 rounded-tl-none'
            }`}
          >
            {isAI && (
              <span className="text-xs font-medium text-purple-600 dark:text-purple-400 block mb-1">
                AI Assistant
              </span>
            )}
            {!isAI && !isGuest && (
              <span className="text-xs font-medium text-blue-600 dark:text-blue-400 block mb-1">
                Staff
                {message.sender?.department_access && message.sender.department_access.length > 0 && (
                  <>
                    {' ('}
                    {message.sender.department_access.map((deptId: string) => {
                      // In real app, you'd lookup department name from dept list
                      const deptNames: Record<string, string> = {
                        housekeeping: 'Housekeeping',
                        engineering: 'Maintenance',
                        food_beverage: 'Food & Beverage',
                        front_desk: 'Front Desk',
                        concierge: 'Concierge',
                        general: 'General',
                      };
                      return deptNames[deptId] || deptId;
                    }).join(', ')}
                    {')'}
                  </>
                )}
              </span>
            )}
            <p className="text-sm whitespace-pre-wrap break-words">
              {message.content}
            </p>
            <div className="flex items-center justify-between gap-2 mt-1">
              <span
                className={`text-xs ${
                  isGuest
                    ? 'text-blue-100'
                    : 'text-gray-400 dark:text-gray-500'
                }`}
              >
                {new Date(message.created_at).toLocaleTimeString([], {
                  hour: '2-digit',
                  minute: '2-digit',
                })}
              </span>
              {hasRequest && isUrgent && (
                <span className="text-xs font-semibold text-red-600 dark:text-red-400 flex items-center gap-1">
                  <span className="w-2 h-2 rounded-full bg-red-500 animate-pulse" />
                  Urgent
                </span>
              )}
            </div>
          </div>

          {/* Request Badge */}
          {hasRequest && message.service_request && (
            <div
              className={`flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium ${
                isGuest
                  ? 'self-end bg-blue-50 dark:bg-blue-900/20'
                  : 'self-start bg-gray-50 dark:bg-gray-800'
              }`}
            >
              <Package className="w-3.5 h-3.5 text-gray-600 dark:text-gray-400" />
              <span className="text-gray-600 dark:text-gray-400">
                {message.service_request.department?.name || 'Service Request'}
              </span>
              <span
                className={`px-2 py-0.5 rounded-full ${getStatusColor(message.service_request.status)}`}
              >
                {message.service_request.status.replace('_', ' ')}
              </span>
            </div>
          )}
        </div>
      </div>
    </div>
  );
}
