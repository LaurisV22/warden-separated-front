import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '@/components/Card';
import { ChartGauge } from '@/components/Charts/ChartGauge';
import Heading from '@/components/Heading';
import { Skeleton } from '@/components/ui/skeleton';
import AppLayout from '@/Layouts/AppLayout';
import { Deferred, Head } from '@inertiajs/react';
import TextLink from '@/components/TextLink';
import type { BreadcrumbItem } from '@/types';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'KRI Monitoring',
        href: '/kri-monitoring',
    },
];

interface Props {
    cddCompletionRate: number;
    highRiskJurisdictionRate: number;
    highRiskCustomerRate: number;
}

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
    cddCompletionRate,
    highRiskJurisdictionRate,
    highRiskCustomerRate,
}: Props) {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="KRI Monitoring" />
            <Heading title="KRI Monitoring" />

            <div className="grid gap-6 xl:grid-cols-2 2xl:grid-cols-3">
                <Card>
                    <CardHeader>
                        <CardTitle>Customers with completed CDD files</CardTitle>
                        <CardDescription>Subtitle placeholder</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Deferred data="cddCompletionRate" fallback={<LoadingSkeleton />}>
                            <ChartGauge value={cddCompletionRate} />
                        </Deferred>
                    </CardContent>
                    <CardFooter>
                        <TextLink href={`/kri-monitoring/cdd`} arrow={true}>
                            View details
                        </TextLink>
                    </CardFooter>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Customers with High-Risk jurisdictions</CardTitle>
                        <CardDescription>Subtitle placeholder</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Deferred data="highRiskJurisdictionRate" fallback={<LoadingSkeleton />}>
                            <ChartGauge value={highRiskJurisdictionRate} />
                        </Deferred>
                    </CardContent>
                    <CardFooter>
                        <TextLink href="#" arrow={true}>
                            View details
                        </TextLink>
                    </CardFooter>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>High-Risk customers vs all customers</CardTitle>
                        <CardDescription>Subtitle placeholder</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Deferred data="highRiskCustomerRate" fallback={<LoadingSkeleton />}>
                            <ChartGauge value={highRiskCustomerRate} />
                        </Deferred>
                    </CardContent>
                    <CardFooter>
                        <TextLink href="#" arrow={true}>
                            View details
                        </TextLink>
                    </CardFooter>
                </Card>
            </div>
        </AppLayout>
    );
}
