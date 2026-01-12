import { useMemo } from 'react';
import type { ChartConfig } from '@/components/ui/chart';
import { DEFAULT_CHART_COLORS, DEFAULT_GRAYSCALE_COLORS } from './chartConstants';

export function useDetectedDataKeys(
    data: Array<Record<string, unknown>>,
    dataKeys?: string[],
    categoryKey: string = 'label'
): string[] {
    return useMemo(() => {
        if (dataKeys && dataKeys.length > 0) {
            return dataKeys;
        }

        if (data.length === 0) {
            return [];
        }

        return Object.keys(data[0]).filter(key => key !== categoryKey);
    }, [data, dataKeys, categoryKey]);
}

export function useChartConfig(
    detectedDataKeys: string[],
    colorConfig: Record<string, { label?: string; color?: string }> = {},
    dataLabels: Record<string, string> = {},
    colors: string[] = DEFAULT_CHART_COLORS
): ChartConfig {
    return useMemo(() => {
        const config: ChartConfig = {
            label: {
                color: '#fff',
            },
            ...colorConfig,
        };

        detectedDataKeys.forEach((key, index) => {
            if (!config[key]) {
                const defaultLabel = key.charAt(0).toUpperCase() + key.slice(1);

                config[key] = {
                    label: dataLabels[key] || defaultLabel,
                    color: colors[index % colors.length],
                };
            }
        });

        return config;
    }, [detectedDataKeys, colorConfig, dataLabels, colors]);
}

export function useColorMap(
    detectedDataKeys: string[],
    grayscaleColors: string[] = DEFAULT_GRAYSCALE_COLORS
): Record<string, { normal: string; grayscale: string }> {
    return useMemo(() => {
        const map: Record<string, { normal: string; grayscale: string }> = {};

        detectedDataKeys.forEach((key, index) => {
            map[`var(--color-${key})`] = {
                normal: `var(--color-${key})`,
                grayscale: grayscaleColors[index % grayscaleColors.length],
            };
        });

        return map;
    }, [detectedDataKeys, grayscaleColors]);
}
