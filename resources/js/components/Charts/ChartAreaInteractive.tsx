import { Area, AreaChart, CartesianGrid, XAxis, YAxis } from 'recharts';
import { ChartContainer, ChartLegend, ChartLegendContent, ChartTooltip, ChartTooltipContent } from '@/components/ui/chart';
import type { ChartAreaInteractiveProps } from '@/types';
import { useDetectedDataKeys, useChartConfig } from './utils/chartHooks';
import { DEFAULT_CHART_COLORS } from './utils/chartConstants';

export function ChartAreaInteractive({
    data,
    dataKeys,
    dataLabels = {},
    categoryKey = 'date',
    colorConfig = {},
    className = 'aspect-auto h-[250px] w-full',
    areaType = 'natural',
    strokeWidth = 2,
    stacked = true,
    gradientOpacity = { start: 0.8, end: 0.1 },
}: ChartAreaInteractiveProps) {
    const detectedDataKeys = useDetectedDataKeys(data, dataKeys, categoryKey);
    const chartConfig = useChartConfig(detectedDataKeys, colorConfig, dataLabels, DEFAULT_CHART_COLORS);

    return (
        <ChartContainer config={chartConfig} className={className}>
            <AreaChart
                data={data}
                margin={{
                    left: 12,
                }}
            >
                <defs>
                    {detectedDataKeys.map((key) => (
                        <linearGradient key={key} id={`fill${key.charAt(0).toUpperCase() + key.slice(1)}`} x1="0" y1="0" x2="0" y2="1">
                            <stop offset="5%" stopColor={`var(--color-${key})`} stopOpacity={gradientOpacity.start} />
                            <stop offset="95%" stopColor={`var(--color-${key})`} stopOpacity={gradientOpacity.end} />
                        </linearGradient>
                    ))}
                </defs>
                <CartesianGrid vertical={false} />
                <YAxis
                    type="number"
                    tickLine={false}
                    axisLine={false}
                    tickMargin={8}
                    width={40}
                />
                <XAxis
                    dataKey={categoryKey}
                    tickLine={false}
                    axisLine={false}
                    tickMargin={8}
                    minTickGap={32}
                    tickFormatter={(value) => {
                        const date = new Date(value);
                        return date.toLocaleDateString('en-US', {
                            month: 'short',
                            day: 'numeric',
                        });
                    }}
                />
                <ChartTooltip
                    cursor={false}
                    content={
                        <ChartTooltipContent
                            labelFormatter={(value) => {
                                return new Date(value).toLocaleDateString('en-US', {
                                    month: 'short',
                                    day: 'numeric',
                                });
                            }}
                            indicator="dot"
                        />
                    }
                />
                <ChartLegend content={<ChartLegendContent className={"recharts-legend"} />} />
                {detectedDataKeys.map((key) => (
                    <Area
                        key={key}
                        dataKey={key}
                        type={areaType}
                        fill={`url(#fill${key.charAt(0).toUpperCase() + key.slice(1)})`}
                        stroke={`var(--color-${key})`}
                        strokeWidth={strokeWidth}
                        stackId={stacked ? "a" : undefined}
                    />
                ))}
            </AreaChart>
        </ChartContainer>
    );
}
