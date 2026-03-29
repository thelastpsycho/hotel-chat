'use client';

interface LineChartProps {
  data: Array<{ date: string; count: number }>;
  label?: string;
  color?: string;
}

export default function LineChart({ data, label, color = '#3B82F6' }: LineChartProps) {
  if (!data || data.length === 0) {
    return (
      <div className="flex items-center justify-center h-64 text-gray-500 dark:text-gray-400">
        No data available
      </div>
    );
  }

  const maxCount = Math.max(...data.map(d => d.count), 1);
  const height = 200;
  const width = 100;
  const padding = 5;

  // Normalize data to percentage
  const normalizedData = data.map(d => ({
    ...d,
    normalized: (d.count / maxCount) * (height - padding * 2),
  }));

  // Generate SVG path
  const pathD = normalizedData.map((d, i) => {
    const x = (i / (normalizedData.length - 1)) * width;
    const y = height - d.normalized - padding;
    return `${i === 0 ? 'M' : 'L'} ${x} ${y}`;
  }).join(' ');

  // Generate area path (closed path for fill)
  const areaPathD = `${pathD} L ${width} ${height} L 0 ${height} Z`;

  // Format date for display
  const formatDate = (dateStr: string) => {
    const date = new Date(dateStr);
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
  };

  return (
    <div className="w-full">
      {label && (
        <h3 className="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
          {label}
        </h3>
      )}
      <div className="relative">
        {/* Y-axis labels */}
        <div className="absolute left-0 top-0 bottom-0 w-8 flex flex-col justify-between text-xs text-gray-500 dark:text-gray-400 py-2">
          <span>{maxCount}</span>
          <span>{Math.round(maxCount / 2)}</span>
          <span>0</span>
        </div>

        {/* Chart area */}
        <svg
          viewBox={`0 0 ${width} ${height}`}
          className="w-full h-48 ml-8"
          preserveAspectRatio="none"
        >
          {/* Grid lines */}
          <line
            x1="0"
            y1={height - padding}
            x2={width}
            y2={height - padding}
            stroke="currentColor"
            className="text-gray-200 dark:text-gray-700"
            strokeWidth="0.5"
          />
          <line
            x1="0"
            y1={height / 2}
            x2={width}
            y2={height / 2}
            stroke="currentColor"
            className="text-gray-200 dark:text-gray-700"
            strokeWidth="0.5"
            strokeDasharray="2"
          />
          <line
            x1="0"
            y1={padding}
            x2={width}
            y2={padding}
            stroke="currentColor"
            className="text-gray-200 dark:text-gray-700"
            strokeWidth="0.5"
            strokeDasharray="2"
          />

          {/* Area fill */}
          <path
            d={areaPathD}
            fill={color}
            fillOpacity="0.1"
          />

          {/* Line */}
          <path
            d={pathD}
            fill="none"
            stroke={color}
            strokeWidth="1.5"
            strokeLinecap="round"
            strokeLinejoin="round"
          />

          {/* Data points */}
          {normalizedData.map((d, i) => {
            const x = (i / (normalizedData.length - 1)) * width;
            const y = height - d.normalized - padding;
            return (
              <circle
                key={i}
                cx={x}
                cy={y}
                r="1.5"
                fill={color}
                className="hover:r-2 transition-all cursor-pointer"
              >
                <title>
                  {formatDate(d.date)}: {d.count} requests
                </title>
              </circle>
            );
          })}
        </svg>

        {/* X-axis labels (show first, middle, last) */}
        <div className="ml-8 flex justify-between text-xs text-gray-500 dark:text-gray-400 mt-1 px-1">
          <span>{formatDate(data[0].date)}</span>
          {data.length > 2 && (
            <span>{formatDate(data[Math.floor(data.length / 2)].date)}</span>
          )}
          <span>{formatDate(data[data.length - 1].date)}</span>
        </div>
      </div>
    </div>
  );
}
