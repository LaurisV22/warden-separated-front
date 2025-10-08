import { Alert, AlertContent, AlertDescription, AlertTitle } from '@/components/Alert';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/Card';
import { DescriptionDetails, DescriptionList, DescriptionTerm } from '@/components/DescriptionList';
import Heading from '@/components/Heading';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Separator } from '@/components/ui/separator';
import AppLayout from '@/Layouts/AppLayout';
import type { BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/react';
import { AlertCircleIcon, AlertTriangleIcon, BarChartIcon, DollarSignIcon, ExternalLinkIcon, FileTextIcon } from 'lucide-react';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Figma Pages',
        href: '/figma',
    },
    {
        title: 'Internal Investigations',
        href: '/figma/internal-investigation',
    },
];

export default function Show() {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Internal Investigation" />

            <div className="flex items-start justify-between">
                <Heading
                    title="Miracle Six Ltd"
                    metadataItems={[
                        <>
                            <span className="pr-2">Case manager - Charlie James</span> <Badge variant="destructive-inverted">Suspended</Badge>
                        </>,
                    ]}
                />

                <Button variant="secondary" size="sm" asChild>
                    <Link href="#">
                        View documents
                        <ExternalLinkIcon />
                    </Link>
                </Button>
            </div>

            <div className="flex h-full flex-1 flex-col gap-4 lg:gap-8">
                <Alert variant="destructive">
                    <AlertCircleIcon />
                    <AlertContent>
                        <AlertTitle>Detected irregularities in transaction patterns, possibly indicative of money laundering</AlertTitle>
                        <AlertDescription>
                            Investigating source of funds, transaction destinations, and frequency of activity to ensure compliance with regulations
                            and identify any potential illicit activity.
                        </AlertDescription>
                    </AlertContent>
                </Alert>

                <div className="grid auto-rows-min gap-2 md:grid-cols-2 lg:grid-cols-4 lg:gap-4">
                    <Card className="flex flex-col justify-between py-4">
                        <FileTextIcon className="text-primary mx-4" />
                        <CardHeader className="px-4">
                            <CardDescription>Reason of investigation</CardDescription>
                            <CardTitle>Transaction Monitoring</CardTitle>
                        </CardHeader>
                    </Card>

                    <Card className="flex flex-col justify-between py-4">
                        <DollarSignIcon className="text-primary mx-4" />
                        <CardHeader className="px-4">
                            <CardDescription>Value of investigation eq. in EUR</CardDescription>
                            <CardTitle>$ 1010.45</CardTitle>
                        </CardHeader>
                    </Card>

                    <Card className="flex flex-col justify-between py-4">
                        <BarChartIcon className="text-primary mx-4" />
                        <CardHeader className="px-4">
                            <CardDescription>Associated TRX qty.</CardDescription>
                            <CardTitle>5</CardTitle>
                        </CardHeader>
                    </Card>

                    <Card className="flex flex-col justify-between py-4">
                        <AlertTriangleIcon className="text-primary mx-4" />
                        <CardHeader className="px-4">
                            <CardDescription>Type of suspicion</CardDescription>
                            <CardTitle>Money Laundering</CardTitle>
                        </CardHeader>
                    </Card>
                </div>

                <Card>
                    <CardContent>
                        <DescriptionList>
                            <DescriptionTerm>Investigation start</DescriptionTerm>
                            <DescriptionDetails>2024/01/05</DescriptionDetails>

                            <DescriptionTerm>Date of transaction</DescriptionTerm>
                            <DescriptionDetails>2024/01/01</DescriptionDetails>

                            <DescriptionTerm>SAR/STR name</DescriptionTerm>
                            <DescriptionDetails>SAR/24/1/2/1</DescriptionDetails>

                            <DescriptionTerm>Customer name</DescriptionTerm>
                            <DescriptionDetails>Company Ltd</DescriptionDetails>

                            <DescriptionTerm>Citizenship</DescriptionTerm>
                            <DescriptionDetails>United Kingdom</DescriptionDetails>

                            <DescriptionTerm>Personal/Company code</DescriptionTerm>
                            <DescriptionDetails>3062387467</DescriptionDetails>

                            <DescriptionTerm>Crypto Wallet</DescriptionTerm>
                            <DescriptionDetails>0x4d51dFCd0a06DcDc92f0C27c1d1A5948eBaDE9e5</DescriptionDetails>

                            <Separator className="my-4 sm:col-span-2" />

                            <DescriptionTerm>SAR/STR</DescriptionTerm>
                            <DescriptionDetails>SAR</DescriptionDetails>

                            <DescriptionTerm>Funds stopped</DescriptionTerm>
                            <DescriptionDetails>-</DescriptionDetails>

                            <DescriptionTerm>Balance</DescriptionTerm>
                            <DescriptionDetails>421.14</DescriptionDetails>

                            <DescriptionTerm>FIU submission</DescriptionTerm>
                            <DescriptionDetails>2024/01/02</DescriptionDetails>
                        </DescriptionList>
                    </CardContent>
                </Card>
            </div>
        </AppLayout>
    );
}
