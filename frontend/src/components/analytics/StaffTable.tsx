'use client';

import { useState } from 'react';
import { StaffPerformance } from '@hotel-system/types';

interface StaffTableProps {
  data: StaffPerformance[];
}

type SortField = 'name' | 'requests_handled' | 'completion_rate' | 'avg_first_response_time' | 'avg_rating';
type SortOrder = 'asc' | 'desc';

export default function StaffTable({ data }: StaffTableProps) {
  const [sortField, setSortField] = useState<SortField>('requests_handled');
  const [sortOrder, setSortOrder] = useState<SortOrder>('desc');

  const handleSort = (field: SortField) => {
    if (sortField === field) {
      setSortOrder(sortOrder === 'asc' ? 'desc' : 'asc');
    } else {
      setSortField(field);
      setSortOrder('desc');
    }
  };

  const sortedData = [...data].sort((a, b) => {
    const aVal = a[sortField];
    const bVal = b[sortField];

    if (aVal === null && bVal === null) return 0;
    if (aVal === null) return 1;
    if (bVal === null) return -1;

    if (typeof aVal === 'number' && typeof bVal === 'number') {
      return sortOrder === 'asc' ? aVal - bVal : bVal - aVal;
    }

    if (typeof aVal === 'string' && typeof bVal === 'string') {
      return sortOrder === 'asc'
        ? aVal.localeCompare(bVal)
        : bVal.localeCompare(aVal);
    }

    return 0;
  });

  const formatResponseTime = (seconds: number) => {
    if (seconds < 60) return `${Math.round(seconds)}s`;
    if (seconds < 3600) return `${Math.round(seconds / 60)}m`;
    return `${Math.round(seconds / 3600)}h`;
  };

  const SortIcon = ({ field }: { field: SortField }) => {
    if (sortField !== field) return null;
    return sortOrder === 'asc' ? (
      <svg className="w-4 h-4 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 15l7-7 7 7" />
      </svg>
    ) : (
      <svg className="w-4 h-4 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 9l-7 7-7-7" />
      </svg>
    );
  };

  return (
    <div className="w-full overflow-x-auto">
      <table className="w-full text-sm">
        <thead>
          <tr className="border-b border-gray-200 dark:border-gray-700">
            <th className="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">
              <button
                onClick={() => handleSort('name')}
                className="flex items-center hover:text-gray-900 dark:hover:text-white transition-colors"
              >
                Staff Name
                <SortIcon field="name" />
              </button>
            </th>
            <th className="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">
              <button
                onClick={() => handleSort('requests_handled')}
                className="flex items-center hover:text-gray-900 dark:hover:text-white transition-colors"
              >
                Requests
                <SortIcon field="requests_handled" />
              </button>
            </th>
            <th className="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">
              <button
                onClick={() => handleSort('completion_rate')}
                className="flex items-center hover:text-gray-900 dark:hover:text-white transition-colors"
              >
                Completion
                <SortIcon field="completion_rate" />
              </button>
            </th>
            <th className="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">
              <button
                onClick={() => handleSort('avg_first_response_time')}
                className="flex items-center hover:text-gray-900 dark:hover:text-white transition-colors"
              >
                Avg Response
                <SortIcon field="avg_first_response_time" />
              </button>
            </th>
            <th className="px-4 py-3 text-left font-medium text-gray-700 dark:text-gray-300">
              <button
                onClick={() => handleSort('avg_rating')}
                className="flex items-center hover:text-gray-900 dark:hover:text-white transition-colors"
              >
                Avg Rating
                <SortIcon field="avg_rating" />
              </button>
            </th>
          </tr>
        </thead>
        <tbody>
          {sortedData.map((staff) => (
            <tr
              key={staff.staff_id}
              className="border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors"
            >
              <td className="px-4 py-3 font-medium text-gray-900 dark:text-white">
                {staff.name}
              </td>
              <td className="px-4 py-3 text-gray-600 dark:text-gray-400">
                {staff.requests_handled}
              </td>
              <td className="px-4 py-3">
                <div className="flex items-center gap-2">
                  <div className="w-20 h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                    <div
                      className="h-full bg-green-500 rounded-full"
                      style={{ width: `${staff.completion_rate}%` }}
                    />
                  </div>
                  <span className="text-gray-600 dark:text-gray-400">
                    {Math.round(staff.completion_rate)}%
                  </span>
                </div>
              </td>
              <td className="px-4 py-3 text-gray-600 dark:text-gray-400">
                {formatResponseTime(staff.avg_first_response_time)}
              </td>
              <td className="px-4 py-3">
                {staff.avg_rating !== null ? (
                  <div className="flex items-center gap-1">
                    <span className="font-medium text-gray-900 dark:text-white">
                      {staff.avg_rating.toFixed(1)}
                    </span>
                    <span className="text-yellow-500">★</span>
                  </div>
                ) : (
                  <span className="text-gray-400 dark:text-gray-600">—</span>
                )}
              </td>
            </tr>
          ))}
        </tbody>
      </table>

      {data.length === 0 && (
        <div className="text-center py-8 text-gray-500 dark:text-gray-400">
          No staff performance data available
        </div>
      )}
    </div>
  );
}
