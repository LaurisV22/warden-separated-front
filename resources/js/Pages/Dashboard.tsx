import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/Card';
import { ChartAreaInteractive } from '@/components/Charts/ChartAreaInteractive';
import { ChartBarHorizontalStacked } from '@/components/Charts/ChartBarHorizontalStacked';
import { ChartBarStacked } from '@/components/Charts/ChartBarStacked';
import { ChartGauge } from '@/components/Charts/ChartGauge';
import { ChartLineMultiple } from '@/components/Charts/ChartLineMultiple';
import Heading from '@/components/Heading';
import { Button } from '@/components/ui/button';
import AppLayout from '@/Layouts/AppLayout';
import { Head, Link } from '@inertiajs/react';
import { ExternalLinkIcon } from 'lucide-react';

export default function Dashboard() {
    const horizontalStackedData = [
        { label: "January", desktop: 186, mobile: 80 },
        { label: "February", desktop: 305, mobile: 200 },
        { label: "March", desktop: 237, mobile: 120 },
        { label: "April", desktop: 73, mobile: 190 },
        { label: "May", desktop: 209, mobile: 130 },
        { label: "June", desktop: 214, mobile: 140 },
    ];

    const stackedData = [
        { label: "January", desktop: 186, tablet: 30, mobile: 80 },
        { label: "February", desktop: 305, tablet: 37, mobile: 200 },
        { label: "March", desktop: 237, tablet: 44, mobile: 120 },
        { label: "April", desktop: 73, tablet: 32, mobile: 190 },
        { label: "May", desktop: 209, tablet: 26, mobile: 130 },
        { label: "June", desktop: 214, tablet: 34, mobile: 140 },
    ];

    const lineData = [
        { label: "January", desktop: 186, mobile: 80 },
        { label: "February", desktop: 305, mobile: 200 },
        { label: "March", desktop: 237, mobile: 120 },
        { label: "April", desktop: 73, mobile: 190 },
        { label: "May", desktop: 209, mobile: 130 },
        { label: "June", desktop: 214, mobile: 140 },
    ];

    const areaData = [
        { date: '2024-01-01', desktop: 222, mobile: 150 },
        { date: '2024-01-02', desktop: 97, mobile: 180 },
        { date: '2024-01-03', desktop: 167, mobile: 120 },
        { date: '2024-01-04', desktop: 242, mobile: 260 },
        { date: '2024-01-05', desktop: 373, mobile: 290 },
        { date: '2024-01-06', desktop: 301, mobile: 340 },
        { date: '2024-01-07', desktop: 245, mobile: 180 },
    ];

    return (
        <AppLayout>
            <Head title="Dashboard" />
            <Heading title="Temporary dashboard" />

            <div className="flex h-full flex-1 flex-col gap-4 lg:gap-8 overflow-x-auto">
                <Card>
                    <CardHeader className="relative">
                        <CardTitle>Area Chart - Interactive</CardTitle>
                        <CardDescription>Last 7 days</CardDescription>
                    </CardHeader>
                    <CardContent className="px-2 pt-4 sm:px-6">
                        <ChartAreaInteractive
                            data={areaData}
                            dataLabels={{
                                desktop: "Desktop",
                                mobile: "Mobile"
                            }}
                        />
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="relative">
                        <CardTitle>Bar Chart - Stacked</CardTitle>
                        <CardDescription>January - June 2024</CardDescription>
                    </CardHeader>
                    <CardContent className="px-2 pt-4 sm:px-6">
                        <ChartBarStacked
                            data={stackedData}
                            dataLabels={{
                                desktop: "Desktop",
                                tablet: "Tablet",
                                mobile: "Mobile"
                            }}
                        />
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="relative">
                        <CardTitle>Bar Chart - Horizontal Stacked</CardTitle>
                        <CardDescription>January - June 2024</CardDescription>
                    </CardHeader>
                    <CardContent className="px-2 pt-4 sm:px-6">
                        <ChartBarHorizontalStacked
                            data={horizontalStackedData}
                            dataLabels={{
                                desktop: "Desktop Users",
                                mobile: "Mobile Users"
                            }}
                        />
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="relative">
                        <CardTitle>Line Chart - Multiple</CardTitle>
                        <CardDescription>January - June 2024</CardDescription>
                    </CardHeader>
                    <CardContent className="px-2 pt-4 sm:px-6">
                        <ChartLineMultiple
                            data={lineData}
                            dataLabels={{
                                desktop: "Desktop",
                                mobile: "Mobile"
                            }}
                        />
                    </CardContent>
                </Card>

                <div className="grid gap-6 md:grid-cols-2">
                    <Card>
                        <CardHeader>
                            <CardTitle>Gauge Chart - Low</CardTitle>
                            <CardDescription>Subtitle placeholder</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <ChartGauge value={14} />
                        </CardContent>
                    </Card>
                    <Card>
                        <CardHeader>
                            <CardTitle>Gauge Chart - Medium</CardTitle>
                            <CardDescription>Subtitle placeholder</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <ChartGauge value={23} />
                        </CardContent>
                    </Card>
                    <Card>
                        <CardHeader>
                            <CardTitle>Gauge Chart - High</CardTitle>
                            <CardDescription>Subtitle placeholder</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <ChartGauge
                                value={56}
                                thresholds={{ low: 20, medium: 40 }}
                            />
                        </CardContent>
                    </Card>
                </div>

                <Card>
                    <CardContent className="flex flex-col gap-4">
                        {(() => {
                            const buttonSizes = ['sm', undefined, undefined, 'lg', 'icon-sm', 'icon', 'icon-lg'] as const;
                            const buttonConfigs = buttonSizes.map((size, index) => ({
                                size: size,
                                hasText: index < 4,
                                hasIcon: index === 2 || index > 3,
                                showTextWithIcon: index === 2,
                            }));

                            const renderButtonGroup = (variant?: string) => (
                                <div className="flex gap-4">
                                    {buttonConfigs.map((config, index) => (
                                        <Button key={index} variant={variant as any} size={config.size as any} asChild>
                                            <Link href="#">
                                                {config.hasText && 'View documents'}
                                                {config.hasIcon && <ExternalLinkIcon />}
                                            </Link>
                                        </Button>
                                    ))}
                                </div>
                            );

                            const variants = [undefined, 'destructive', 'secondary', 'secondary-destructive', 'tertiary', 'tertiary-destructive'];
                            return variants.map((variant, index) => <div key={index}>{renderButtonGroup(variant)}</div>);
                        })()}
                    </CardContent>
                </Card>
            </div>
        </AppLayout>
    );
}
