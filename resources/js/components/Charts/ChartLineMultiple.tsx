import { CartesianGrid, Line, LineChart, XAxis, YAxis } from 'recharts';
import { ChartContainer, ChartLegend, ChartLegendContent, ChartTooltip } from '@/components/ui/chart';
import type { ChartLineMultipleProps } from '@/types';
import { useDetectedDataKeys, useChartConfig } from './utils/chartHooks';
import { DEFAULT_CHART_COLORS } from './utils/chartConstants';

const CustomBadgeDot = (props: { cx?: number; cy?: number; value?: number; stroke?: string; isActive?: boolean }) => {
    const { cx, cy, value, stroke, isActive = false } = props;

    if (!cx || !cy || value === undefined) {
        return null;
    }

    const badgeWidth = 25;
    const badgeHeight = 18;

    return (
        <g>
            <rect
                x={cx - badgeWidth / 2}
                y={cy - badgeHeight / 2}
                width={badgeWidth}
                height={badgeHeight}
                rx={4}
                fill={stroke}
                stroke={isActive ? stroke : "#fff"}
                strokeWidth={2}
            />
            <text
                x={cx}
                y={cy + 1}
                textAnchor="middle"
                dominantBaseline="middle"
                fill="#fff"
                fontSize={10}
                fontWeight="700"
            >
                {value}
            </text>
        </g>
    );
};

export function ChartLineMultiple({
    data,
    dataKeys,
    dataLabels = {},
    categoryKey = 'label',
    colorConfig = {},
    className = 'aspect-auto h-[250px] w-full',
    lineType = 'monotone',
    strokeWidth = 3,
    showDots = true,
}: ChartLineMultipleProps) {
    const detectedDataKeys = useDetectedDataKeys(data, dataKeys, categoryKey);
    const chartConfig = useChartConfig(detectedDataKeys, colorConfig, dataLabels, DEFAULT_CHART_COLORS);

    return (
        <ChartContainer config={chartConfig} className={className}>
            <LineChart
                accessibilityLayer
                data={data}
                margin={{
                    top: 20,
                    left: 25,
                    right: 25,
                }}
            >
                <CartesianGrid vertical={false} />
                <YAxis
                    type="number"
                    tickLine={false}
                    axisLine={false}
                    tickMargin={15}
                />
                <XAxis
                    dataKey={categoryKey}
                    tickLine={false}
                    axisLine={false}
                    tickMargin={8}
                    tickFormatter={(value) => value.slice(0, 3)}
                />
                <ChartTooltip cursor={true} content={() => null} />
                <ChartLegend content={<ChartLegendContent className={"recharts-legend"} />} />
                {detectedDataKeys.map((key) => (
                    <Line
                        key={key}
                        dataKey={key}
                        type={lineType}
                        stroke={`var(--color-${key})`}
                        strokeWidth={strokeWidth}
                        dot={showDots ? <CustomBadgeDot stroke={`var(--color-${key})`} /> : false}
                        activeDot={showDots ? <CustomBadgeDot stroke={`var(--color-${key})`} isActive={true} /> : false}
                    />
                ))}
            </LineChart>
        </ChartContainer>
    );
}
