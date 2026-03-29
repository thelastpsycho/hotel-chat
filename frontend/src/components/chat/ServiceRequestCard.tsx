'use client';

import { useState } from 'react';
import { ServiceRequest } from '@hotel-system/types';
import {
  Package,
  ChevronDown,
  ChevronUp,
  Clock,
  AlertTriangle,
  CheckCircle2,
  Loader2,
  User,
  Building2,
  FileText,
} from 'lucide-react';

interface ServiceRequestCardProps {
  request: ServiceRequest;
}

export function ServiceRequestCard({ request }: ServiceRequestCardProps) {
  const [isExpanded, setIsExpanded] = useState(false);

  const getStatusIcon = (status: string) => {
    switch (status) {
      case 'pending':
        return <Clock className="w-4 h-4" />;
      case 'in_progress':
        return <Loader2 className="w-4 h-4 animate-spin" />;
      case 'completed':
        return <CheckCircle2 className="w-4 h-4" />;
      default:
        return <Clock className="w-4 h-4" />;
    }
  };

  const getStatusColor = (status: string) => {
    switch (status) {
      case 'pending':
        return 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400 border-yellow-200 dark:border-yellow-800';
      case 'in_progress':
        return 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400 border-blue-200 dark:border-blue-800';
      case 'completed':
        return 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400 border-green-200 dark:border-green-800';
      default:
        return 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-400 border-gray-200 dark:border-gray-700';
    }
  };

  const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleString([], {
      month: 'short',
      day: 'numeric',
      hour: '2-digit',
      minute: '2-digit',
    });
  };

  return (
    <div
      className={`rounded-lg border transition-all ${
        request.is_urgent
          ? 'border-red-200 dark:border-red-800 bg-red-50/50 dark:bg-red-900/10'
          : 'border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800'
      }`}
    >
      {/* Header */}
      <div
        className="flex items-center justify-between p-4 cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors"
        onClick={() => setIsExpanded(!isExpanded)}
      >
        <div className="flex items-center gap-3">
          <div
            className={`p-2 rounded-lg ${
              request.is_urgent
                ? 'bg-red-100 dark:bg-red-900/30'
                : 'bg-gray-100 dark:bg-gray-700'
            }`}
          >
            {request.is_urgent ? (
              <AlertTriangle className="w-5 h-5 text-red-600 dark:text-red-400" />
            ) : (
              <Package className="w-5 h-5 text-gray-600 dark:text-gray-400" />
            )}
          </div>

          <div>
            <h4 className="font-semibold text-gray-900 dark:text-gray-100">
              {request.department?.name || 'Service Request'}
            </h4>
            <p className="text-sm text-gray-500 dark:text-gray-400 line-clamp-1">
              {request.description}
            </p>
          </div>
        </div>

        <div className="flex items-center gap-2">
          <span
            className={`flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium ${getStatusColor(
              request.status
            )}`}
          >
            {getStatusIcon(request.status)}
            {request.status.replace('_', ' ')}
          </span>
          {isExpanded ? (
            <ChevronUp className="w-5 h-5 text-gray-400" />
          ) : (
            <ChevronDown className="w-5 h-5 text-gray-400" />
          )}
        </div>
      </div>

      {/* Expanded Details */}
      {isExpanded && (
        <div className="px-4 pb-4 space-y-3 border-t border-gray-200 dark:border-gray-700 pt-4">
          {/* Description */}
          <div className="flex items-start gap-2">
            <FileText className="w-4 h-4 text-gray-400 mt-0.5 flex-shrink-0" />
            <div>
              <p className="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">
                Description
              </p>
              <p className="text-sm text-gray-700 dark:text-gray-300">
                {request.description}
              </p>
            </div>
          </div>

          {/* Room Info */}
          <div className="flex items-center gap-2">
            <Building2 className="w-4 h-4 text-gray-400 flex-shrink-0" />
            <div>
              <p className="text-xs font-medium text-gray-500 dark:text-gray-400 mb-0.5">
                Room
              </p>
              <p className="text-sm text-gray-700 dark:text-gray-300">
                {request.room?.room_number || 'Not specified'}
              </p>
            </div>
          </div>

          {/* Assigned Staff */}
          {request.assigned_staff && (
            <div className="flex items-center gap-2">
              <User className="w-4 h-4 text-gray-400 flex-shrink-0" />
              <div>
                <p className="text-xs font-medium text-gray-500 dark:text-gray-400 mb-0.5">
                  Assigned To
                </p>
                <p className="text-sm text-gray-700 dark:text-gray-300">
                  {request.assigned_staff.name}
                </p>
              </div>
            </div>
          )}

          {/* Guest Details */}
          {request.guest_details && (
            <div className="flex items-start gap-2">
              <User className="w-4 h-4 text-gray-400 mt-0.5 flex-shrink-0" />
              <div>
                <p className="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">
                  Guest Notes
                </p>
                <p className="text-sm text-gray-700 dark:text-gray-300">
                  {request.guest_details}
                </p>
              </div>
            </div>
          )}

          {/* AI Classification Info */}
          <div className="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-3 space-y-1">
            <p className="text-xs font-medium text-purple-700 dark:text-purple-400">
              AI Classification
            </p>
            {request.ai_confidence && (
              <div className="flex items-center justify-between text-xs">
                <span className="text-gray-600 dark:text-gray-400">Confidence</span>
                <span className="font-mono text-gray-900 dark:text-gray-100">
                  {Math.round(request.ai_confidence * 100)}%
                </span>
              </div>
            )}
          </div>

          {/* Status History */}
          {request.status_history && request.status_history.length > 0 && (
            <div>
              <p className="text-xs font-medium text-gray-500 dark:text-gray-400 mb-2">
                Status History
              </p>
              <div className="space-y-2">
                {request.status_history.slice(0, 5).map((history) => (
                  <div
                    key={history.id}
                    className="flex items-center justify-between text-xs"
                  >
                    <div className="flex items-center gap-2">
                      {getStatusIcon(history.to_status)}
                      <span className="text-gray-700 dark:text-gray-300">
                        {history.from_status
                          ? `${history.from_status.replace('_', ' ')} → `
                          : ''}
                        {history.to_status.replace('_', ' ')}
                      </span>
                    </div>
                    <span className="text-gray-500 dark:text-gray-400">
                      {formatDate(history.created_at)}
                    </span>
                  </div>
                ))}
              </div>
            </div>
          )}

          {/* Timestamps */}
          <div className="flex items-center justify-between text-xs text-gray-400 dark:text-gray-500 pt-2 border-t border-gray-200 dark:border-gray-700">
            <span>Created {formatDate(request.created_at)}</span>
            {request.completed_at && (
              <span>Completed {formatDate(request.completed_at)}</span>
            )}
          </div>
        </div>
      )}
    </div>
  );
}
