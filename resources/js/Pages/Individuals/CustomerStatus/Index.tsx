import AppLayout from '@/Layouts/AppLayout';
import type { BreadcrumbItem } from '@/types';
import { Head, usePage } from '@inertiajs/react';
import { Card, CardDescription, CardFooter, CardHeader, CardTitle } from '@/components/Card';
import IndividualsLayout from '@/Layouts/Individuals/Layout';
import { Badge } from '@/components/ui/badge';
import TextLink from '@/components/TextLink';
import HeadingSmall from '@/components/HeadingSmall';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Individuals',
        href: '/individuals',
    },
    {
        title: 'Customer Status',
        href: '',
    },
];

export default function Index() {
    const { individual } = usePage().props;

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Customer Status" />

            <IndividualsLayout individual={individual}>
                <div className="grid auto-rows-min gap-4 md:grid-cols-2 lg:grid-cols-4 lg:gap-8">
                    <Card className="flex flex-row justify-between gap-0 md:col-span-2 lg:col-span-4">
                        <CardHeader className="grow">
                            <div className="flex items-center gap-4">
                                <CardTitle>Customer risk level</CardTitle>
                                <Badge variant="destructive" size="lg">
                                    High
                                </Badge>
                            </div>
                            <CardDescription>
                                Gambling operator incorporated in an Isle of Man, operating in Estonia, expecting high monthly volumes within the EU.
                                Customer base - natural persons. Expected outgoing payments - salaries and other business expenses.
                            </CardDescription>
                        </CardHeader>
                        <CardFooter>
                            <TextLink href="#" arrow={true}>
                                View more
                            </TextLink>
                        </CardFooter>
                    </Card>

                    <Card className="flex flex-col justify-between">
                        <CardHeader className="gap-4">
                            <Badge variant="destructive" size="lg">
                                Critical
                            </Badge>
                            <CardTitle>Product / Service</CardTitle>
                            <CardDescription>20 points. Gambling Industry.</CardDescription>
                        </CardHeader>
                        <CardFooter>
                            <TextLink href="#" arrow={true}>
                                View more
                            </TextLink>
                        </CardFooter>
                    </Card>

                    <Card className="flex flex-col justify-between">
                        <CardHeader className="gap-4">
                            <Badge variant="warning" size="lg">
                                Medium
                            </Badge>
                            <CardTitle>Geographic</CardTitle>
                            <CardDescription>10 points. Incorporation country Isle of Man. Country of Residence - Estonia.</CardDescription>
                        </CardHeader>
                        <CardFooter>
                            <TextLink href="#" arrow={true}>
                                View more
                            </TextLink>
                        </CardFooter>
                    </Card>

                    <Card className="flex flex-col justify-between">
                        <CardHeader className="gap-4">
                            <Badge variant="success" size="lg">
                                Low
                            </Badge>
                            <CardTitle>Transaction</CardTitle>
                            <CardDescription>5 points. Low value, high volume SEPA transactions.</CardDescription>
                        </CardHeader>
                        <CardFooter>
                            <TextLink href="#" arrow={true}>
                                View more
                            </TextLink>
                        </CardFooter>
                    </Card>

                    <Card className="flex flex-col justify-between">
                        <CardHeader className="gap-4">
                            <Badge variant="warning" size="lg">
                                Medium
                            </Badge>
                            <CardTitle>Channel</CardTitle>
                            <CardDescription>Account opened remotely.</CardDescription>
                        </CardHeader>
                        <CardFooter>
                            <TextLink href="#" arrow={true}>
                                View more
                            </TextLink>
                        </CardFooter>
                    </Card>
                </div>

                <HeadingSmall title="Risk list statuses" />

                <div className="grid auto-rows-min gap-4 md:grid-cols-2 lg:grid-cols-3 lg:gap-8">
                    <Card className="flex flex-row justify-between gap-0 md:col-span-2 lg:col-span-3">
                        <CardHeader className="grow gap-0">
                            <div className="flex items-center gap-4">
                                <CardTitle>Customer status</CardTitle>
                                <Badge variant="success" size="lg">
                                    Active
                                </Badge>
                            </div>
                        </CardHeader>
                        <CardFooter>
                            <TextLink href="#" arrow={true}>
                                Reference link
                            </TextLink>
                        </CardFooter>
                    </Card>

                    <Card className="flex flex-col justify-between">
                        <CardHeader className="gap-4">
                            <Badge variant="success" size="lg">
                                No
                            </Badge>
                            <CardTitle>PEP list status</CardTitle>
                        </CardHeader>
                        <CardFooter>
                            <TextLink href="#" arrow={true}>
                                Reference link
                            </TextLink>
                        </CardFooter>
                    </Card>

                    <Card className="flex flex-col justify-between">
                        <CardHeader className="gap-4">
                            <Badge variant="destructive" size="lg">
                                Yes
                            </Badge>
                            <CardTitle>Adverse media list status</CardTitle>
                            <CardDescription>Unreliable platform, high amounts of complaints.</CardDescription>
                        </CardHeader>
                        <CardFooter>
                            <TextLink href="#" arrow={true}>
                                Reference link
                            </TextLink>
                        </CardFooter>
                    </Card>

                    <Card className="flex flex-col justify-between">
                        <CardHeader className="gap-4">
                            <Badge variant="success" size="lg">
                                No
                            </Badge>
                            <CardTitle>Sanctions list status</CardTitle>
                        </CardHeader>
                        <CardFooter>
                            <TextLink href="#" arrow={true}>
                                Reference link
                            </TextLink>
                        </CardFooter>
                    </Card>
                </div>
            </IndividualsLayout>
        </AppLayout>
    );
}
