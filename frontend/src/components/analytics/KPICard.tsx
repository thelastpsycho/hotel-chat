interface KPICardProps {
  label: string;
  value: string | number;
  change?: number;
  changeType?: 'increase' | 'decrease' | 'neutral';
  icon?: React.ReactNode;
  color?: 'blue' | 'green' | 'amber' | 'purple' | 'red';
}

const colorClasses = {
  blue: {
    bg: 'bg-blue-50 dark:bg-blue-900/20',
    text: 'text-blue-600 dark:text-blue-400',
    border: 'border-blue-200 dark:border-blue-800',
  },
  green: {
    bg: 'bg-green-50 dark:bg-green-900/20',
    text: 'text-green-600 dark:text-green-400',
    border: 'border-green-200 dark:border-green-800',
  },
  amber: {
    bg: 'bg-amber-50 dark:bg-amber-900/20',
    text: 'text-amber-600 dark:text-amber-400',
    border: 'border-amber-200 dark:border-amber-800',
  },
  purple: {
    bg: 'bg-purple-50 dark:bg-purple-900/20',
    text: 'text-purple-600 dark:text-purple-400',
    border: 'border-purple-200 dark:border-purple-800',
  },
  red: {
    bg: 'bg-red-50 dark:bg-red-900/20',
    text: 'text-red-600 dark:text-red-400',
    border: 'border-red-200 dark:border-red-800',
  },
};

export default function KPICard({
  label,
  value,
  change,
  changeType = 'neutral',
  icon,
  color = 'blue',
}: KPICardProps) {
  const classes = colorClasses[color];

  return (
    <div className={`p-4 rounded-lg border ${classes.border} ${classes.bg}`}>
      <div className="flex items-center justify-between">
        <div className="flex-1">
          <p className="text-sm font-medium text-gray-600 dark:text-gray-400">
            {label}
          </p>
          <p className={`text-2xl font-bold mt-1 ${classes.text}`}>
            {value}
          </p>
          {change !== undefined && (
            <p className={`text-xs mt-1 ${
              changeType === 'increase' ? 'text-green-600 dark:text-green-400' :
              changeType === 'decrease' ? 'text-red-600 dark:text-red-400' :
              'text-gray-500 dark:text-gray-400'
            }`}>
              {changeType === 'increase' && '↑'}
              {changeType === 'decrease' && '↓'}
              {changeType === 'neutral' && '→'}
              {Math.abs(change)}% from last period
            </p>
          )}
        </div>
        {icon && (
          <div className={`ml-4 p-2 rounded-lg ${classes.bg} ${classes.text}`}>
            {icon}
          </div>
        )}
      </div>
    </div>
  );
}
