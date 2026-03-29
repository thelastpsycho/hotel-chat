'use client';

import { Bell, Wrench, Utensils, UserCircle, HelpCircle } from 'lucide-react';

interface QuickAction {
  id: string;
  label: string;
  icon: React.ComponentType<{ className?: string }>;
  description: string;
}

const quickActions: QuickAction[] = [
  {
    id: 'housekeeping',
    label: 'Housekeeping',
    icon: Bell,
    description: 'Towels, cleaning, toiletries',
  },
  {
    id: 'maintenance',
    label: 'Maintenance',
    icon: Wrench,
    description: 'Repairs, AC, plumbing issues',
  },
  {
    id: 'room-service',
    label: 'Room Service',
    icon: Utensils,
    description: 'Food and beverages',
  },
  {
    id: 'front-desk',
    label: 'Front Desk',
    icon: UserCircle,
    description: 'Check-in, questions, concierge',
  },
  {
    id: 'other',
    label: 'Other',
    icon: HelpCircle,
    description: 'Anything else I can help with?',
  },
];

interface QuickActionsProps {
  onSelectAction: (action: QuickAction) => void;
  disabled?: boolean;
}

export function QuickActions({ onSelectAction, disabled = false }: QuickActionsProps) {
  return (
    <div className="px-4 py-3 bg-gray-50 dark:bg-gray-800/50 border-b border-gray-200 dark:border-gray-700">
      <p className="text-xs font-medium text-gray-600 dark:text-gray-400 mb-2">
        Quick Requests
      </p>
      <div className="flex gap-2 overflow-x-auto pb-1 scrollbar-thin scrollbar-thumb-gray-300 dark:scrollbar-thumb-gray-600 scrollbar-track-transparent">
        {quickActions.map((action) => {
          const Icon = action.icon;
          return (
            <button
              key={action.id}
              onClick={() => onSelectAction(action)}
              disabled={disabled}
              className="flex items-center gap-2 px-3 py-2 bg-white dark:bg-gray-800 hover:bg-blue-50 dark:hover:bg-blue-900/20 border border-gray-200 dark:border-gray-700 hover:border-blue-300 dark:hover:border-blue-700 rounded-lg transition-all group flex-shrink-0 disabled:opacity-50 disabled:cursor-not-allowed"
              title={action.description}
            >
              <Icon className="w-4 h-4 text-gray-500 dark:text-gray-400 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors" />
              <span className="text-sm font-medium text-gray-700 dark:text-gray-300 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                {action.label}
              </span>
            </button>
          );
        })}
      </div>
    </div>
  );
}

export type { QuickAction };
