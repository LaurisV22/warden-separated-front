import { useMemo } from 'react';
import { Label, PolarRadiusAxis, RadialBar, RadialBarChart } from "recharts";
import { ChartConfig, ChartContainer } from "@/components/ui/chart";
import type { ChartGaugeProps } from '@/types';

const defaultThresholds = {
    low: 15,
    medium: 24,
};

const defaultColorConfig = {
    low: {
        startColor: "#039855",
        endColor: "#32D583",
    },
    medium: {
        startColor: "#F79009",
        endColor: "#FEC84B",
    },
    high: {
        startColor: "#E31B54",
        endColor: "#FD6F8E",
    },
};

const defaultLegendLabels = {
    low: "Low",
    medium: "Medium",
    high: "High",
};

const chartConfig = {
    value: {
        label: "Value",
    },
} satisfies ChartConfig;

export function ChartGauge({
    value,
    className,
    thresholds = defaultThresholds,
    colorConfig = defaultColorConfig,
    rangeLabels,
    legendLabels = defaultLegendLabels,
}: ChartGaugeProps) {
    const rangeConfig = useMemo(() => {
        return {
            low: {
                ...defaultColorConfig.low,
                ...colorConfig.low,
                label: legendLabels.low,
                rangeLabel: rangeLabels?.low || `0-${thresholds.low}%`,
            },
            medium: {
                ...defaultColorConfig.medium,
                ...colorConfig.medium,
                label: legendLabels.medium,
                rangeLabel: rangeLabels?.medium || `${thresholds.low + 1}-${thresholds.medium}%`,
            },
            high: {
                ...defaultColorConfig.high,
                ...colorConfig.high,
                label: legendLabels.high,
                rangeLabel: rangeLabels?.high || `${thresholds.medium + 1}%+`,
            },
        };
    }, [thresholds, colorConfig, rangeLabels, legendLabels]);

    const currentRange = useMemo(() => {
        if (value >= 0 && value <= thresholds.low) {
            return 'low';
        }

        if (value >= thresholds.low + 1 && value <= thresholds.medium) {
            return 'medium';
        }

        return 'high';
    }, [value, thresholds]);

    const currentConfig = rangeConfig[currentRange];
    const gradientId = `gaugeGradient-${value}-${Date.now()}`;
    const chartData = [{ name: "gauge", value: value, fill: `url(#${gradientId})` }];
    const endAngle = 180 - (value / 100) * 180;

    return (
        <div className={className}>
            <div className="flex flex-col gap-6">
                <div className="flex items-start gap-x-12 h-[85px]">
                    <div className="relative aspect-square w-[160px] shrink-0">
                        <ChartContainer config={chartConfig} className="size-full">
                            <RadialBarChart
                                data={[{ value: 100 }]}
                                startAngle={180}
                                endAngle={0}
                                innerRadius={71}
                                outerRadius={114}
                            >
                                <defs>
                                    <linearGradient id={gradientId} x1="0%" y1="0%" x2="100%" y2="0%">
                                        <stop offset="0%" stopColor={currentConfig.startColor} />
                                        <stop offset="100%" stopColor={currentConfig.endColor} />
                                    </linearGradient>
                                </defs>
                                <PolarRadiusAxis tick={false} tickLine={false} axisLine={false}>
                                    <Label
                                        content={({ viewBox }) => {
                                            if (viewBox && "cx" in viewBox && "cy" in viewBox) {
                                                return (
                                                    <text x={viewBox.cx} y={(viewBox.cy ?? 0) - 18} textAnchor="middle" dominantBaseline="middle">
                                                        <tspan
                                                            x={viewBox.cx}
                                                            y={(viewBox.cy ?? 0) - 18}
                                                            className="fill-current text-2xl font-semibold"
                                                        >
                                                            {value}%
                                                        </tspan>
                                                    </text>
                                                )
                                            }
                                        }}
                                    />
                                </PolarRadiusAxis>
                                <RadialBar
                                    dataKey="value"
                                    cornerRadius={10}
                                    fill="#f2f4f7"
                                />
                            </RadialBarChart>
                        </ChartContainer>
                        <ChartContainer config={chartConfig} className="absolute inset-0 size-full">
                            <RadialBarChart
                                data={chartData}
                                startAngle={180}
                                endAngle={endAngle}
                                innerRadius={71}
                                outerRadius={114}
                            >
                                <PolarRadiusAxis tick={false} tickLine={false} axisLine={false} />
                                <RadialBar
                                    dataKey="value"
                                    cornerRadius={10}
                                    fill={`url(#${gradientId})`}
                                />
                            </RadialBarChart>
                        </ChartContainer>
                    </div>

                    <div className="flex flex-col gap-1 mt-2">
                        <div className="flex items-center gap-2">
                            <div className="size-2 shrink-0 rounded-full bg-success-600" />
                            <div className="text-sm text-foreground">
                                <span className="font-bold">{rangeConfig.low.label}</span>
                                <span className="ml-2">{rangeConfig.low.rangeLabel}</span>
                            </div>
                        </div>
                        <div className="flex items-center gap-2">
                            <div className="size-2 shrink-0 rounded-full bg-warning-500" />
                            <div className="text-sm text-foreground">
                                <span className="font-bold">{rangeConfig.medium.label}</span>
                                <span className="ml-2">{rangeConfig.medium.rangeLabel}</span>
                            </div>
                        </div>
                        <div className="flex items-center gap-2">
                            <div className="size-2 shrink-0 rounded-full bg-error-500" />
                            <div className="text-sm text-foreground">
                                <span className="font-bold">{rangeConfig.high.label}</span>
                                <span className="ml-2">{rangeConfig.high.rangeLabel}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}
