import type { BarShapeProps, CustomBarLabelProps } from '@/types';

interface ColorMapEntry {
    normal: string;
    grayscale: string;
}

interface CreateCustomBarShapeOptions {
    activeIndex: number | null;
    colorMap: Record<string, ColorMapEntry>;
}

interface CreateCustomBarLabelOptions {
    activeIndex: number | null;
}

export function createCustomBarShape({ activeIndex, colorMap }: CreateCustomBarShapeOptions) {
    return function CustomBarShape(props: BarShapeProps) {
        const { x, y, width, height, index, fill, radius } = props;
        const isActive = activeIndex === null || activeIndex === index;

        const fillColor = fill && colorMap[fill]
            ? (isActive ? colorMap[fill].normal : colorMap[fill].grayscale)
            : fill;

        if (x === undefined || y === undefined || width === undefined || height === undefined) {
            return null;
        }

        let pathData = '';
        if (Array.isArray(radius)) {
            const [topLeft, topRight, bottomRight, bottomLeft] = radius;
            pathData = `
                M ${x! + topLeft},${y}
                L ${x! + width! - topRight},${y}
                Q ${x! + width!},${y} ${x! + width!},${y! + topRight}
                L ${x! + width!},${y! + height! - bottomRight}
                Q ${x! + width!},${y! + height!} ${x! + width! - bottomRight},${y! + height!}
                L ${x! + bottomLeft},${y! + height!}
                Q ${x},${y! + height!} ${x},${y! + height! - bottomLeft}
                L ${x},${y! + topLeft}
                Q ${x},${y} ${x! + topLeft},${y}
                Z
            `;
        }

        return pathData ? (
            <path
                d={pathData}
                fill={fillColor}
            />
        ) : (
            <rect
                x={x}
                y={y}
                width={width}
                height={height}
                fill={fillColor}
                rx={typeof radius === 'number' ? radius : 0}
            />
        );
    };
}

export function createCustomBarLabel({ activeIndex }: CreateCustomBarLabelOptions) {
    return function CustomBarLabel(props: CustomBarLabelProps) {
        const { x, y, width, height, value, index } = props;
        const isActive = activeIndex === null || activeIndex === index;

        return (
            <text
                x={Number(x) + Number(width) / 2}
                y={Number(y) + Number(height) / 2}
                fill={isActive ? '#fff' : 'var(--muted-foreground)'}
                textAnchor="middle"
                dominantBaseline="middle"
                fontSize={12}
                fontWeight="700"
            >
                {value}
            </text>
        );
    };
}
