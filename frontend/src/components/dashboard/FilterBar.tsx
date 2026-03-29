'use client';

import { Department, DashboardStats } from '@hotel-system/types';

interface FilterBarProps {
  filters: {
    status: string | null;
    department_id: string | null;
    is_urgent: boolean | null;
  };
  setFilters: (filters: any) => void;
  departments: Department[];
  userDepartmentAccess: string[];
  stats: DashboardStats | null;
}

export default function FilterBar({
  filters,
  setFilters,
  departments,
  userDepartmentAccess,
  stats,
}: FilterBarProps) {
  const removeFilter = (key: string) => {
    setFilters({ ...filters, [key]: null });
  };

  const activeFilters = [
    filters.status && { key: 'status', label: `Status: ${filters.status}` },
    filters.department_id && {
      key: 'department_id',
      label: `Dept: ${departments.find(d => d.id === filters.department_id)?.name || filters.department_id}`,
    },
    filters.is_urgent !== null && { key: 'is_urgent', label: filters.is_urgent ? 'Urgent only' : 'Normal only' },
  ].filter(Boolean);

  return (
    <div className="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-4 py-3">
      {/* Filter Controls */}
      <div className="flex flex-wrap gap-3 mb-2">
        {/* Status Filter */}
        <select
          value={filters.status || ''}
          onChange={(e) => setFilters({ ...filters, status: e.target.value || null })}
          className="px-3 py-1.5 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
        >
          <option value="">All Statuses</option>
          <option value="pending">Pending</option>
          <option value="in_progress">In Progress</option>
          <option value="completed">Completed</option>
        </select>

        {/* Department Filter */}
        <select
          value={filters.department_id || ''}
          onChange={(e) => setFilters({ ...filters, department_id: e.target.value || null })}
          className="px-3 py-1.5 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
        >
          <option value="">All Departments</option>
          {departments
            .filter(d => userDepartmentAccess.includes(d.id))
            .map(d => (
              <option key={d.id} value={d.id}>{d.name}</option>
            ))}
        </select>

        {/* Urgency Filter */}
        <select
          value={filters.is_urgent === null ? '' : filters.is_urgent.toString()}
          onChange={(e) => {
            const val = e.target.value;
            setFilters({
              ...filters,
              is_urgent: val === '' ? null : val === 'true',
            });
          }}
          className="px-3 py-1.5 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
        >
          <option value="">All Urgency</option>
          <option value="true">Urgent</option>
          <option value="false">Normal</option>
        </select>
      </div>

      {/* Active Filter Chips & Stats */}
      <div className="flex items-center justify-between">
        <div className="flex flex-wrap gap-2">
          {activeFilters.map((filter: any) => (
            <button
              key={filter.key}
              onClick={() => removeFilter(filter.key)}
              className="inline-flex items-center gap-1 px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 rounded-full hover:bg-blue-200 dark:hover:bg-blue-800"
            >
              {filter.label}
              <svg className="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          ))}
        </div>

        {/* Quick Stats */}
        {stats && (
          <div className="flex gap-4 text-xs">
            <span className="text-gray-600 dark:text-gray-400">
              <span className="font-medium text-yellow-600 dark:text-yellow-400">{stats.pending}</span> Pending
            </span>
            <span className="text-gray-600 dark:text-gray-400">
              <span className="font-medium text-blue-600 dark:text-blue-400">{stats.in_progress}</span> In Progress
            </span>
            <span className="text-gray-600 dark:text-gray-400">
              <span className="font-medium text-green-600 dark:text-green-400">{stats.completed}</span> Completed
            </span>
            {stats.urgent > 0 && (
              <span className="text-gray-600 dark:text-gray-400">
                <span className="font-medium text-red-600 dark:text-red-400">{stats.urgent}</span> Urgent
              </span>
            )}
          </div>
        )}
      </div>
    </div>
  );
}
