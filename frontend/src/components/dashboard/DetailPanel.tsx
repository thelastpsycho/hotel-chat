'use client';

import { useState } from 'react';
import { ServiceRequest, User } from '@hotel-system/types';
import StaffChat from './StaffChat';
import { formatDistanceToNow } from 'date-fns';

interface DetailPanelProps {
  request: ServiceRequest | null;
  staff: User[];
  onClose: () => void;
}

export default function DetailPanel({ request, staff, onClose }: DetailPanelProps) {
  const [isUpdating, setIsUpdating] = useState(false);

  if (!request) {
    return (
      <div className="h-full flex items-center justify-center text-gray-500 dark:text-gray-400">
        <p>Select a request to view details</p>
      </div>
    );
  }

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

  const updateStatus = async (newStatus: string) => {
    setIsUpdating(true);
    try {
      const token = localStorage.getItem('token');
      await fetch(`/api/v1/service-requests/${request.id}`, {
        method: 'PATCH',
        headers: {
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token}`,
        },
        body: JSON.stringify({ status: newStatus }),
      });
      window.location.reload();
    } catch (error) {
      console.error('Failed to update status:', error);
    } finally {
      setIsUpdating(false);
    }
  };

  const assignTo = async (staffId: string) => {
    setIsUpdating(true);
    try {
      const token = localStorage.getItem('token');
      await fetch(`/api/v1/service-requests/${request.id}`, {
        method: 'PATCH',
        headers: {
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token}`,
        },
        body: JSON.stringify({ assigned_staff_id: staffId }),
      });
      window.location.reload();
    } catch (error) {
      console.error('Failed to assign:', error);
    } finally {
      setIsUpdating(false);
    }
  };

  const selfAssign = async () => {
    setIsUpdating(true);
    try {
      const token = localStorage.getItem('token');
      await fetch(`/api/v1/service-requests/${request.id}/self-assign`, {
        method: 'POST',
        headers: {
          Authorization: `Bearer ${token}`,
        },
      });
      window.location.reload();
    } catch (error) {
      console.error('Failed to self-assign:', error);
    } finally {
      setIsUpdating(false);
    }
  };

  return (
    <div className="h-full flex flex-col bg-white dark:bg-gray-800">
      {/* Header */}
      <div className="flex items-center justify-between p-4 border-b border-gray-200 dark:border-gray-700">
        <h2 className="text-lg font-semibold text-gray-900 dark:text-white">
          Request Details
        </h2>
        <button
          onClick={onClose}
          className="md:hidden p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded"
        >
          <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <div className="flex-1 overflow-y-auto">
        {/* Request Info */}
        <div className="p-4 space-y-4">
          {/* Room and Time */}
          <div className="flex items-center justify-between">
            <div>
              <span className="text-2xl font-bold text-gray-900 dark:text-white">
                {request.room?.room_number || 'Unknown'}
              </span>
              <span className="ml-2 text-sm text-gray-500 dark:text-gray-400">
                {formatDistanceToNow(new Date(request.created_at), { addSuffix: true })}
              </span>
            </div>
            {request.is_urgent && (
              <span className="inline-flex items-center px-2 py-1 rounded text-sm font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                <svg className="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                  <path fillRule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clipRule="evenodd" />
                </svg>
                Urgent
              </span>
            )}
          </div>

          {/* Status */}
          <div className="flex items-center gap-2">
            <label className="text-sm font-medium text-gray-700 dark:text-gray-300">Status:</label>
            <select
              value={request.status}
              onChange={(e) => updateStatus(e.target.value)}
              disabled={isUpdating}
              className={`
                px-3 py-1.5 rounded-lg text-sm font-medium border-0 cursor-pointer
                ${getStatusColor(request.status)}
                disabled:opacity-50
              `}
            >
              <option value="pending">Pending</option>
              <option value="in_progress">In Progress</option>
              <option value="completed">Completed</option>
            </select>
          </div>

          {/* Department */}
          {request.department && (
            <div>
              <span className="text-sm font-medium text-gray-700 dark:text-gray-300">Department:</span>
              <span className="ml-2 text-sm text-gray-900 dark:text-white">
                {request.department.name}
              </span>
            </div>
          )}

          {/* Assignment */}
          <div className="flex items-center gap-2">
            <label className="text-sm font-medium text-gray-700 dark:text-gray-300">Assigned to:</label>
            {request.assigned_staff ? (
              <div className="flex items-center gap-2">
                <div className="relative">
                  <div className="w-6 h-6 rounded-full bg-blue-500 flex items-center justify-center text-white text-xs">
                    {request.assigned_staff.name.charAt(0)}
                  </div>
                  {(request.assigned_staff as any).is_online && (
                    <div className="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-green-500 rounded-full border-2 border-white dark:border-gray-800" />
                  )}
                </div>
                <span className="text-sm text-gray-900 dark:text-white">
                  {request.assigned_staff.name}
                </span>
              </div>
            ) : (
              <span className="text-sm text-gray-500 dark:text-gray-400">Unassigned</span>
            )}
          </div>

          {/* Assignment Actions */}
          <div className="flex gap-2">
            <select
              onChange={(e) => e.target.value && assignTo(e.target.value)}
              disabled={isUpdating}
              className="flex-1 px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white disabled:opacity-50"
              defaultValue=""
            >
              <option value="">Reassign to staff...</option>
              {request.assigned_staff && (
                <option value={request.assigned_staff.id}>
                  {request.assigned_staff.name} (Current)
                </option>
              )}
              {staff
                .filter(s => s.id !== request.assigned_staff?.id)
                .map(s => (
                  <option key={s.id} value={s.id}>
                    {s.name}
                  </option>
                ))}
            </select>

            {!request.assigned_staff && (
              <button
                onClick={selfAssign}
                disabled={isUpdating}
                className="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg disabled:opacity-50"
              >
                Assign to me
              </button>
            )}
          </div>

          {/* Description */}
          <div>
            <label className="text-sm font-medium text-gray-700 dark:text-gray-300">Description:</label>
            <p className="mt-1 text-sm text-gray-900 dark:text-white whitespace-pre-wrap">
              {request.description}
            </p>
          </div>

          {/* Guest Details */}
          {request.guest_details && (
            <div>
              <label className="text-sm font-medium text-gray-700 dark:text-gray-300">Guest Details:</label>
              <p className="mt-1 text-sm text-gray-600 dark:text-gray-400">
                {request.guest_details}
              </p>
            </div>
          )}
        </div>

        {/* Divider */}
        <div className="border-t border-gray-200 dark:border-gray-700" />

        {/* Chat Section */}
        <div className="flex-1">
          <StaffChat conversationId={request.conversation_id} />
        </div>
      </div>
    </div>
  );
}
