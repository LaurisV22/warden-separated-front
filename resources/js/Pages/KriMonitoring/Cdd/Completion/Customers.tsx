import { Card, CardContent } from '@/components/Card';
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
        title: 'Completion',
        href: '/kri-monitoring/cdd/completion',
    },
    {
        title: 'Customers',
        href: '',
    },
];

interface Props {
    customers: CustomerData[];
    riskLevelLabel: string;
    dayLabel?: string;
}

export default function CompletionDetailsCustomers({ customers, riskLevelLabel, dayLabel }: Props) {
    const columns = [
        {
            accessorKey: 'name',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Name, Surname, Legal name" />,
            cell: ({ row }) => {
                return <div className="font-semibold text-foreground">{row.getValue('name')}</div>;
            },
        },
        {
            accessorKey: 'customer_type',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Customer type" />,
            cell: ({ row }) => {
                const type = row.getValue('customer_type') as string;

                return type.charAt(0).toUpperCase() + type.slice(1);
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
                    very_high: 'Very high',
                    high: 'High',
                    medium: 'Medium',
                    low: 'Low',
                    prohibited: 'Prohibited',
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
                const href =
                    customer.customer_type === 'private'
                        ? `/individuals/${customer.id}/customer-status`
                        : `/corporates/${customer.id}/customer-status`;

                return (
                    <div className="-my-2 text-right">
                        <Button variant="tertiary" size="icon-sm" asChild>
                            <Link href={href}>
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

    const title = dayLabel ? `Customers - ${riskLevelLabel} - ${dayLabel}` : `Customers - ${riskLevelLabel}`;

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={title} />
            <Heading title={title} />

            <Card>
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
