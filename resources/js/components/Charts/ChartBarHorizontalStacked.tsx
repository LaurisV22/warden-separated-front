import { useState, useMemo } from 'react';
import { Bar, BarChart, CartesianGrid, LabelList, XAxis, YAxis } from "recharts";
import { ChartContainer, ChartLegend, ChartLegendContent, ChartTooltip } from '@/components/ui/chart';
import type { ChartBarHorizontalStackedProps } from '@/types';
import { createCustomBarShape, createCustomBarLabel } from './utils/grayscaleBarHelpers';
import { useDetectedDataKeys, useChartConfig, useColorMap } from './utils/chartHooks';
import { DEFAULT_CHART_COLORS } from './utils/chartConstants';

export function ChartBarHorizontalStacked({
    data,
    dataKeys,
    dataLabels = {},
    categoryKey = 'label',
    colorConfig = {},
    className = 'aspect-auto h-[300px] w-full',
    maxBarSize = 32,
}: ChartBarHorizontalStackedProps) {
    const [activeIndex, setActiveIndex] = useState<number | null>(null);

    const detectedDataKeys = useDetectedDataKeys(data, dataKeys, categoryKey);
    const chartConfig = useChartConfig(detectedDataKeys, colorConfig, dataLabels, DEFAULT_CHART_COLORS);
    const colorMap = useColorMap(detectedDataKeys);

    const CustomBarShape = useMemo(
        () => createCustomBarShape({ activeIndex, colorMap }),
        [activeIndex, colorMap]
    );

    const CustomBarLabel = useMemo(
        () => createCustomBarLabel({ activeIndex }),
        [activeIndex]
    );

    const getBarRadius = (index: number, total: number): [number, number, number, number] => {
        if (total === 1) {
            return [5, 5, 5, 5];
        }

        if (index === 0) {
            return [5, 0, 0, 5];
        }

        if (index === total - 1) {
            return [0, 5, 5, 0];
        }

        return [0, 0, 0, 0];
    };

    return (
        <ChartContainer config={chartConfig} className={className}>
            <BarChart
                accessibilityLayer
                data={data}
                layout="vertical"
                maxBarSize={maxBarSize}
                margin={{
                    left: 16,
                }}
                onMouseMove={(state) => {
                    if (state.isTooltipActive) {
                        setActiveIndex(state.activeTooltipIndex ?? null);
                    }
                }}
                onMouseLeave={() => {
                    setActiveIndex(null);
                }}
            >
                <CartesianGrid horizontal={false} />
                <YAxis
                    dataKey={categoryKey}
                    type="category"
                    tickLine={false}
                    axisLine={false}
                    tickMargin={8}
                />
                <XAxis
                    type="number"
                    tickLine={false}
                    axisLine={false}
                    tickMargin={8}
                />
                <ChartTooltip cursor={false} content={() => null} />
                <ChartLegend content={<ChartLegendContent className={"recharts-legend"} />} />
                {detectedDataKeys.map((key, index) => (
                    <Bar
                        key={key}
                        dataKey={key}
                        layout="vertical"
                        stackId="a"
                        fill={`var(--color-${key})`}
                        radius={getBarRadius(index, detectedDataKeys.length)}
                        shape={CustomBarShape as any}
                    >
                        <LabelList
                            dataKey={key}
                            position="inside"
                            className="font-bold"
                            fontSize={12}
                            content={CustomBarLabel as any}
                        />
                    </Bar>
                ))}
            </BarChart>
        </ChartContainer>
    );
}
