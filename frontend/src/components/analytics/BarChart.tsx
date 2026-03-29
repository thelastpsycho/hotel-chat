'use client';

interface BarChartProps {
  data: Array<{ label: string; value: number; color?: string }>;
  label?: string;
}

const defaultColors = [
  '#3B82F6', // blue
  '#8B5CF6', // purple
  '#EC4899', // pink
  '#F59E0B', // amber
  '#10B981', // green
  '#6366F1', // indigo
  '#EF4444', // red
  '#14B8A6', // teal
];

export default function BarChart({ data, label }: BarChartProps) {
  if (!data || data.length === 0) {
    return (
      <div className="flex items-center justify-center h-64 text-gray-500 dark:text-gray-400">
        No data available
      </div>
    );
  }

  const maxValue = Math.max(...data.map(d => d.value), 1);
  const barHeight = 24;
  const gap = 8;
  const totalHeight = data.length * (barHeight + gap) - gap;

  return (
    <div className="w-full">
      {label && (
        <h3 className="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
          {label}
        </h3>
      )}
      <div className="space-y-2" style={{ height: `${totalHeight}px` }}>
        {data.map((item, index) => {
          const barWidth = (item.value / maxValue) * 100;
          const color = item.color || defaultColors[index % defaultColors.length];

          return (
            <div key={index} className="flex items-center gap-3">
              {/* Label */}
              <div className="w-28 text-xs text-gray-600 dark:text-gray-400 truncate flex-shrink-0">
                {item.label}
              </div>

              {/* Bar container */}
              <div className="flex-1 h-6 bg-gray-100 dark:bg-gray-800 rounded overflow-hidden">
                {/* Bar */}
                <div
                  className="h-full rounded transition-all duration-500 ease-out"
                  style={{
                    width: `${barWidth}%`,
                    backgroundColor: color,
                  }}
                />
              </div>

              {/* Value */}
              <div className="w-12 text-xs font-medium text-gray-700 dark:text-gray-300 text-right flex-shrink-0">
                {item.value}
              </div>
            </div>
          );
        })}
      </div>

      {/* Legend */}
      <div className="mt-4 flex flex-wrap gap-4 text-xs">
        {data.map((item, index) => {
          const color = item.color || defaultColors[index % defaultColors.length];
          return (
            <div key={index} className="flex items-center gap-1.5">
              <div
                className="w-3 h-3 rounded"
                style={{ backgroundColor: color }}
              />
              <span className="text-gray-600 dark:text-gray-400">{item.label}</span>
            </div>
          );
        })}
      </div>
    </div>
  );
}
