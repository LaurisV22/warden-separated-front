import { useState, useMemo } from 'react';
import { Bar, BarChart, CartesianGrid, XAxis, YAxis } from 'recharts';
import { ChartContainer, ChartLegend, ChartLegendContent, ChartTooltip, ChartTooltipContent } from '@/components/ui/chart';
import type { ChartBarStackedProps } from '@/types';
import { createCustomBarShape } from './utils/grayscaleBarHelpers';
import { useDetectedDataKeys, useChartConfig, useColorMap } from './utils/chartHooks';
import { DEFAULT_CHART_COLORS } from './utils/chartConstants';

export function ChartBarStacked({
    data,
    dataKeys,
    dataLabels = {},
    categoryKey = 'label',
    colorConfig = {},
    className = 'aspect-auto h-[250px] w-full',
    maxBarSize = 56,
}: ChartBarStackedProps) {
    const [activeIndex, setActiveIndex] = useState<number | null>(null);

    const detectedDataKeys = useDetectedDataKeys(data, dataKeys, categoryKey);
    const chartConfig = useChartConfig(detectedDataKeys, colorConfig, dataLabels, DEFAULT_CHART_COLORS);
    const colorMap = useColorMap(detectedDataKeys);

    const CustomBarShape = useMemo(
        () => createCustomBarShape({ activeIndex, colorMap }),
        [activeIndex, colorMap]
    );

    const getBarRadius = (index: number, total: number): number | [number, number, number, number] => {
        if (total === 1) {
            return 4;
        }

        if (index === 0) {
            return [0, 0, 4, 4];
        }

        if (index === total - 1) {
            return [4, 4, 0, 0];
        }

        return 0;
    };

    return (
        <ChartContainer config={chartConfig} className={className}>
            <BarChart
                accessibilityLayer
                data={data}
                maxBarSize={maxBarSize}
                onMouseMove={(state) => {
                    if (state.isTooltipActive) {
                        setActiveIndex(state.activeTooltipIndex ?? null);
                    }
                }}
                onMouseLeave={() => {
                    setActiveIndex(null);
                }}
            >
                <CartesianGrid vertical={false} />
                <YAxis
                    type="number"
                    tickLine={false}
                    axisLine={false}
                    tickMargin={8}
                />
                <XAxis
                    dataKey={categoryKey}
                    tickLine={false}
                    axisLine={false}
                    tickMargin={8}
                    tickFormatter={(value) => value.slice(0, 3)}
                />
                <ChartTooltip cursor={false} content={<ChartTooltipContent hideLabel />} />
                <ChartLegend content={<ChartLegendContent className={"recharts-legend"} />} />
                {detectedDataKeys.map((key, index) => (
                    <Bar
                        key={key}
                        dataKey={key}
                        stackId="a"
                        fill={`var(--color-${key})`}
                        radius={getBarRadius(index, detectedDataKeys.length)}
                        shape={CustomBarShape as any}
                    />
                ))}
            </BarChart>
        </ChartContainer>
    );
}
