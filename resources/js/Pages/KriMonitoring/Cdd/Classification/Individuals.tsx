import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/Card';
import Heading from '@/components/Heading';
import AppLayout from '@/Layouts/AppLayout';
import { Head, Link } from '@inertiajs/react';
import type { BreadcrumbItem } from '@/types';
import { DataTableColumnHeader } from '@/components/DataTable/DataTableColumnHeader';
import { Button } from '@/components/ui/button';
import { ChevronRightIcon } from 'lucide-react';
import { DataTable } from '@/components/DataTable/DataTable';
import { Badge } from '@/components/ui/badge';
import type { CustomerData } from '@/types/kri-monitoring';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'KRI Monitoring',
        href: '/kri-monitoring',
    },
    {
        title: 'CDD',
        href: '/kri-monitoring/cdd',
    },
    {
        title: 'Classification',
        href: '/kri-monitoring/cdd/classification',
    },
    {
        title: 'Individuals',
        href: '',
    },
];

interface Props {
    customers: CustomerData[];
}

export default function RiskLevelsClassificationsIndividuals({ customers }: Props) {
    const columns = [
        {
            accessorKey: 'name',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Name, Surname, Legal name" />,
            cell: ({ row }) => {
                return <div className="font-semibold text-foreground">{row.getValue('name')}</div>;
            },
        },
        {
            accessorKey: 'email',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Email address" />,
        },
        {
            accessorKey: 'risk_level',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Risk level" />,
            cell: ({ row }) => {
                const level = row.getValue('risk_level') as string;
                const labels = {
                    low: 'Low',
                    medium: 'Medium',
                    high: 'High',
                    critical: 'Critical',
                };

                return <Badge variant="secondary">{labels[level] || level}</Badge>;
            },
            enableSorting: false,
            enableHiding: false,
        },
        {
            id: 'actions',
            cell: ({ row }) => {
                const customer = row.original;

                return (
                    <div className="-my-2 text-right">
                        <Button variant="tertiary" size="icon-sm" asChild>
                            <Link href={`/individuals/${customer.id}/customer-status`}>
                                <ChevronRightIcon />
                            </Link>
                        </Button>
                    </div>
                );
            },
            enableSorting: false,
            enableHiding: false,
        },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Private customers of ID verification classification" />
            <Heading title="Private customers of ID verification classification" />

            <Card>
                <CardHeader>
                    <CardTitle>Individual Customers</CardTitle>
                    <CardDescription>Showing unique customers from the last 30 days.</CardDescription>
                </CardHeader>
                <CardContent className="px-0">
                    <DataTable
                        data={customers}
                        columns={columns}
                        searchable
                        searchableColumn="name"
                        searchPlaceholder="Search"
                        pagination
                    />
                </CardContent>
            </Card>
        </AppLayout>
    );
}
