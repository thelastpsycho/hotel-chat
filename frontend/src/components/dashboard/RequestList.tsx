'use client';

import { ServiceRequest } from '@hotel-system/types';
import { formatDistanceToNow } from 'date-fns';

interface RequestListProps {
  requests: ServiceRequest[];
  selectedRequestId: string | null;
  onSelectRequest: (id: string) => void;
}

export default function RequestList({
  requests,
  selectedRequestId,
  onSelectRequest,
}: RequestListProps) {
  const getStatusColor = (status: string) => {
    switch (status) {
      case 'pending':
        return 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200';
      case 'in_progress':
        return 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200';
      case 'completed':
        return 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200';
      default:
        return 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
    }
  };

  const getDepartmentColor = (deptName: string) => {
    switch (deptName?.toLowerCase()) {
      case 'housekeeping':
        return 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200';
      case 'engineering':
      case 'maintenance':
        return 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200';
      case 'food & beverage':
        return 'bg-pink-100 text-pink-800 dark:bg-pink-900 dark:text-pink-200';
      case 'front desk':
      case 'concierge':
        return 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900 dark:text-cyan-200';
      default:
        return 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
    }
  };

  if (requests.length === 0) {
    return (
      <div className="flex items-center justify-center h-full text-gray-500 dark:text-gray-400">
        <p>No requests found</p>
      </div>
    );
  }

  return (
    <div className="overflow-y-auto h-full">
      {requests.map((request) => (
        <button
          key={request.id}
          onClick={() => onSelectRequest(request.id)}
          className={`
            w-full text-left p-4 border-b border-gray-200 dark:border-gray-700
            transition-all duration-200
            ${selectedRequestId === request.id
              ? 'bg-blue-50 dark:bg-blue-900/20 border-l-4 border-l-blue-500'
              : 'hover:bg-gray-50 dark:hover:bg-gray-800 border-l-4 border-l-transparent'
            }
            ${(request as any).isNew ? 'animate-flash' : ''}
          `}
        >
          <div className="flex items-start justify-between gap-3">
            {/* Room Number */}
            <div className="flex-shrink-0">
              <span className="text-sm font-semibold text-gray-900 dark:text-white">
                {request.room?.room_number || 'Unknown'}
              </span>
              {request.is_urgent && (
                <span className="ml-2 inline-flex items-center">
                  <svg className="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fillRule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clipRule="evenodd" />
                  </svg>
                </span>
              )}
            </div>

            {/* Middle Info */}
            <div className="flex-1 min-w-0">
              <p className="text-xs text-gray-500 dark:text-gray-400 mb-1">
                {formatDistanceToNow(new Date(request.created_at), { addSuffix: true })}
              </p>
              <p className="text-sm text-gray-600 dark:text-gray-300 truncate">
                {request.description}
              </p>
            </div>

            {/* Badges */}
            <div className="flex flex-col gap-1 items-end">
              <span className={`
                inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                ${getStatusColor(request.status)}
              `}>
                {request.status === 'in_progress' ? 'In Progress' :
                 request.status.charAt(0).toUpperCase() + request.status.slice(1)}
              </span>
              {request.department && (
                <span className={`
                  inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                  ${getDepartmentColor(request.department.name)}
                `}>
                  {request.department.name}
                </span>
              )}
            </div>
          </div>

          {/* Assigned Staff */}
          {request.assigned_staff && (
            <div className="mt-2 flex items-center gap-2">
              <div className="relative">
                <div className="w-5 h-5 rounded-full bg-blue-500 flex items-center justify-center text-white text-xs">
                  {request.assigned_staff.name.charAt(0)}
                </div>
                {/* Online indicator */}
                {(request.assigned_staff as any).is_online && (
                  <div className="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-green-500 rounded-full border-2 border-white dark:border-gray-800" />
                )}
              </div>
              <span className="text-xs text-gray-600 dark:text-gray-400">
                {request.assigned_staff.name}
              </span>
            </div>
          )}
        </button>
      ))}
    </div>
  );
}
