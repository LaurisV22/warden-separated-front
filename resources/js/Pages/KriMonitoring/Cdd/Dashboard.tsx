import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '@/components/Card';
import { ChartGauge } from '@/components/Charts/ChartGauge';
import Heading from '@/components/Heading';
import { Skeleton } from '@/components/ui/skeleton';
import AppLayout from '@/Layouts/AppLayout';
import { Deferred, Head } from '@inertiajs/react';
import TextLink from '@/components/TextLink';
import type { BreadcrumbItem } from '@/types';
import { ChartLineMultiple } from '@/components/Charts/ChartLineMultiple';
import { ChartBarStacked } from '@/components/Charts/ChartBarStacked';
import { EmptyState } from '@/components/EmptyState';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'KRI Monitoring',
        href: '/kri-monitoring',
    },
    {
        title: 'CDD',
        href: '',
    },
];

const LoadingSkeleton = () => (
    <div className="flex items-center h-[85px] space-x-12">
        <div className="shrink-0 w-40">
            <Skeleton className="rounded-full h-16 w-16" />
        </div>
        <div className="flex-1 space-y-2">
            <Skeleton className="h-4 w-24" />
            <Skeleton className="h-4 w-20" />
            <Skeleton className="h-4 w-16" />
        </div>
    </div>
);

export default function Index({
    completedFilesPercentage,
    classificationsBasedOnRiskLevels,
    completionLevel,
    expiredFilesProjection,
    expiredFilesPercentage,
}) {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Customers with completed CDD files (%)" />
            <Heading title="Customers with completed CDD files (%)" />

            <div className="grid gap-6 xl:grid-cols-2">
                <Card>
                    <CardHeader className="relative">
                        <CardTitle>Total customers with completed CDD files (%)</CardTitle>
                        <CardDescription>Share of customers from whole customer base over the last 30 days, grouped by week.</CardDescription>
                    </CardHeader>
                    <CardContent className="px-2 pt-4 sm:px-6">
                        <Deferred data="completedFilesPercentage" fallback={<LoadingSkeleton />}>
                            {completedFilesPercentage && completedFilesPercentage.length > 0 ? (
                                <ChartLineMultiple
                                    data={completedFilesPercentage}
                                    dataLabels={{
                                        customers: 'Customers',
                                    }}
                                />
                            ) : (
                                <EmptyState />
                            )}
                        </Deferred>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="relative">
                        <CardTitle>Customers classifications based on risk levels</CardTitle>
                        <CardDescription>Total classifications over the last 30 days.</CardDescription>
                    </CardHeader>
                    <CardContent className="px-2 pt-4 sm:px-6">
                        <Deferred data="classificationsBasedOnRiskLevels" fallback={<LoadingSkeleton />}>
                            {classificationsBasedOnRiskLevels && classificationsBasedOnRiskLevels.length > 0 ? (
                                <ChartBarStacked
                                    data={classificationsBasedOnRiskLevels}
                                    dataLabels={{
                                        private: 'Private',
                                        company: 'Company',
                                    }}
                                />
                            ) : (
                                <EmptyState />
                            )}
                        </Deferred>
                    </CardContent>
                    <CardFooter>
                        <TextLink href={`/kri-monitoring/cdd/classification`} arrow={true}>
                            View details
                        </TextLink>
                    </CardFooter>
                </Card>

                <Card className="xl:col-span-2">
                    <CardHeader className="relative">
                        <CardTitle>CDD process completion details</CardTitle>
                        <CardDescription>Completion breakdown by risk level over the last 30 days, grouped by week.</CardDescription>
                    </CardHeader>
                    <CardContent className="px-2 pt-4 sm:px-6">
                        <Deferred data="completionLevel" fallback={<LoadingSkeleton />}>
                            {completionLevel && completionLevel.length > 0 ? (
                                <ChartBarStacked
                                    data={completionLevel}
                                    dataLabels={{
                                        very_high: 'Very high',
                                        high: 'High',
                                        medium: 'Medium',
                                        low: 'Low',
                                        prohibited: 'Prohibited',
                                    }}
                                />
                            ) : (
                                <EmptyState />
                            )}
                        </Deferred>
                    </CardContent>
                    <CardFooter>
                        <TextLink href="/kri-monitoring/cdd/completion" arrow={true}>
                            View details
                        </TextLink>
                    </CardFooter>
                </Card>

                <Card>
                    <CardHeader className="relative">
                        <CardTitle>Projection of customers with expired CDD status</CardTitle>
                        <CardDescription>Projected expirations for the next 30 days, grouped by week.</CardDescription>
                    </CardHeader>
                    <CardContent className="px-2 pt-4 sm:px-6">
                        <Deferred data="expiredFilesProjection" fallback={<LoadingSkeleton />}>
                            {expiredFilesProjection && expiredFilesProjection.length > 0 ? (
                                <ChartLineMultiple
                                    data={expiredFilesProjection}
                                    dataLabels={{
                                        private: 'Private',
                                        company: 'Company',
                                    }}
                                />
                            ) : (
                                <EmptyState />
                            )}
                        </Deferred>
                    </CardContent>
                    <CardFooter>
                        <TextLink href={`/kri-monitoring/cdd/expiration/projection`} arrow={true}>
                            View details
                        </TextLink>
                    </CardFooter>
                </Card>

                <Card>
                    <CardHeader className="relative">
                        <CardTitle>Customers with expired CDD files</CardTitle>
                        <CardDescription>Percentage of customers with expired CDD files over the last 30 days, grouped by week.</CardDescription>
                    </CardHeader>
                    <CardContent className="px-2 pt-4 sm:px-6">
                        <Deferred data="expiredFilesPercentage" fallback={<LoadingSkeleton />}>
                            {expiredFilesPercentage && expiredFilesPercentage.length > 0 ? (
                                <ChartLineMultiple
                                    data={expiredFilesPercentage}
                                    dataLabels={{
                                        customers: 'Customers',
                                    }}
                                />
                            ) : (
                                <EmptyState />
                            )}
                        </Deferred>
                    </CardContent>
                    <CardFooter>
                        <TextLink href="/kri-monitoring/cdd/expiration/current" arrow={true}>
                            View details
                        </TextLink>
                    </CardFooter>
                </Card>
            </div>
        </AppLayout>
    );
}
