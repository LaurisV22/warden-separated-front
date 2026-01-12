import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/Card';
import Heading from '@/components/Heading';
import { Skeleton } from '@/components/ui/skeleton';
import AppLayout from '@/Layouts/AppLayout';
import { Deferred, Head, Link } from '@inertiajs/react';
import type { BreadcrumbItem } from '@/types';
import { ChartLineMultiple } from '@/components/Charts/ChartLineMultiple';
import { DataTableColumnHeader } from '@/components/DataTable/DataTableColumnHeader';
import { format } from 'date-fns';
import { Button } from '@/components/ui/button';
import { ChevronRightIcon } from 'lucide-react';
import { DataTable } from '@/components/DataTable/DataTable';
import type { ChartDataPoint, CustomerData } from '@/types/kri-monitoring';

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
        title: 'Expiration Projection',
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

interface Props {
    expiredFilesProjection: ChartDataPoint[];
    customers: CustomerData[];
}

export default function ExpirationProjection({ expiredFilesProjection, customers }: Props) {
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
            accessorKey: 'expiration_date',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Expiration date" />,
            cell: ({ row }) => {
                const date = row.getValue('expiration_date') as string;

                if (!date) {
                    return null;
                }

                return <div>{format(new Date(date), 'dd.MM.yyyy')}</div>;
            },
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

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Projection of customers with expired CDD status" />
            <Heading title="Projection of customers with expired CDD status" />

            <div className="flex h-full flex-1 flex-col gap-4 lg:gap-8 overflow-x-auto">
                <Card>
                    <CardHeader className="relative">
                        <CardTitle>Projection of customers with expired CDD status</CardTitle>
                        <CardDescription>Share of customers from whole customer base.</CardDescription>
                    </CardHeader>
                    <CardContent className="px-2 pt-4 sm:px-6">
                        <Deferred data="expiredFilesProjection" fallback={<LoadingSkeleton />}>
                            <ChartLineMultiple
                                data={expiredFilesProjection}
                                dataLabels={{
                                    private: 'Private',
                                    company: 'Company',
                                }}
                            />
                        </Deferred>
                    </CardContent>
                </Card>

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
            </div>
        </AppLayout>
    );
}
