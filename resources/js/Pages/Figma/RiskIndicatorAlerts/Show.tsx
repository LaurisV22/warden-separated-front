import { Alert, AlertActions, AlertContent, AlertDescription, AlertTitle } from '@/components/Alert';
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '@/components/Card';
import Heading from '@/components/Heading';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import AppLayout from '@/Layouts/AppLayout';
import type { BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/react';
import { AlertCircleIcon } from 'lucide-react';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Figma Pages',
        href: '/figma',
    },
    {
        title: 'Risk Indicator Alerts',
        href: '/figma/risk-indicator-alert',
    },
];

export default function Show() {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Risk Indicator Alert" />
            <Heading
                title="% of High risk Customers"
                metadataItems={[
                    '2024/05/17',
                    <>
                        <span className="pr-2">Priority Level</span> <Badge variant="destructive-inverted">High</Badge>
                    </>,
                ]}
            />

            <div className="flex h-full flex-1 flex-col gap-4 lg:gap-8">
                <Alert variant="destructive" onClose={() => console.log('Closed')}>
                    <AlertCircleIcon />
                    <AlertContent>
                        <AlertTitle>Increased number of customers from High-risk jurisdictions</AlertTitle>
                        <AlertDescription>
                            Customers from High-risk jurisdictions increased during last month, reaching 15% of total customer portfolio.
                        </AlertDescription>
                    </AlertContent>

                    <AlertActions>
                        <Button variant="destructive">View decision</Button>
                    </AlertActions>
                </Alert>

                <div className="grid auto-rows-min gap-4 md:grid-cols-2 lg:gap-8">
                    <Card className="flex flex-col justify-between">
                        <CardHeader className="gap-1">
                            <div className="flex items-center gap-3">
                                <CardTitle>Customer risk level</CardTitle>
                                <Badge variant="destructive" size="lg">
                                    High
                                </Badge>
                            </div>
                            <CardDescription>Last status update 31-01-2025</CardDescription>
                        </CardHeader>
                        <CardFooter>...todo</CardFooter>
                    </Card>

                    <Card className="flex flex-col justify-between">
                        <CardHeader className="gap-1">
                            <div className="flex items-center gap-3">
                                <CardTitle>Threshold status</CardTitle>
                                <Badge variant="destructive" size="lg">
                                    Breached
                                </Badge>
                            </div>
                            <CardDescription>Benchmark at 20%</CardDescription>
                        </CardHeader>
                        <CardFooter>...todo</CardFooter>
                    </Card>

                    <Card className="md:col-span-2">
                        <CardHeader>
                            <CardTitle>Customers from High-risk jurisdictions historical data</CardTitle>
                            <CardDescription>Share of customers from whole customer base.</CardDescription>
                        </CardHeader>
                        <CardContent className="px-2 pt-4 sm:px-6 sm:pt-6">...todo</CardContent>
                    </Card>
                </div>
            </div>
        </AppLayout>
    );
}
