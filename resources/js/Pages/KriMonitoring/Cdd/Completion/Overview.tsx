import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/Card';
import Heading from '@/components/Heading';
import { Skeleton } from '@/components/ui/skeleton';
import AppLayout from '@/Layouts/AppLayout';
import { Deferred, Head, Link } from '@inertiajs/react';
import type { BreadcrumbItem } from '@/types';
import { DataTableColumnHeader } from '@/components/DataTable/DataTableColumnHeader';
import { DataTable } from '@/components/DataTable/DataTable';
import { ChartBarStacked } from '@/components/Charts/ChartBarStacked';
import type { ChartDataPoint, CompletionData } from '@/types/kri-monitoring';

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
    completionLevel: ChartDataPoint[];
    completions: CompletionData[];
}

export default function CompletionDetails({ completionLevel, completions }: Props) {
    const columns = [
        {
            accessorKey: 'id',
            header: ({ column }) => <DataTableColumnHeader column={column} title="No" />,
        },
        {
            accessorKey: 'day',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Week" />,
            cell: ({ row }) => {
                return <div className="font-semibold text-foreground">{row.getValue('day')}</div>;
            },
            enableHiding: false,
        },
        {
            accessorKey: 'very_high',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Very high" />,
            cell: ({ row }) => {
                return (
                    <Link
                        href={`/kri-monitoring/cdd/completion/customers?level=very_high&date=${row.original?.date}`}
                        className="font-medium text-blue-600 hover:text-blue-500"
                    >
                        {row.getValue('very_high')}
                    </Link>
                );
            },
            enableHiding: false,
        },
        {
            accessorKey: 'high',
            header: ({ column }) => <DataTableColumnHeader column={column} title="High" />,
            cell: ({ row }) => {
                return (
                    <Link
                        href={`/kri-monitoring/cdd/completion/customers?level=high&date=${row.original?.date}`}
                        className="font-medium text-blue-600 hover:text-blue-500"
                    >
                        {row.getValue('high')}
                    </Link>
                );
            },
            enableHiding: false,
        },
        {
            accessorKey: 'medium',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Medium" />,
            cell: ({ row }) => {
                return (
                    <Link
                        href={`/kri-monitoring/cdd/completion/customers?level=medium&date=${row.original?.date}`}
                        className="font-medium text-blue-600 hover:text-blue-500"
                    >
                        {row.getValue('medium')}
                    </Link>
                );
            },
            enableHiding: false,
        },
        {
            accessorKey: 'low',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Low" />,
            cell: ({ row }) => {
                return (
                    <Link
                        href={`/kri-monitoring/cdd/completion/customers?level=low&date=${row.original?.date}`}
                        className="font-medium text-blue-600 hover:text-blue-500"
                    >
                        {row.getValue('low')}
                    </Link>
                );
            },
            enableHiding: false,
        },
        {
            accessorKey: 'prohibited',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Prohibited" />,
            cell: ({ row }) => {
                return (
                    <Link
                        href={`/kri-monitoring/cdd/completion/customers?level=prohibited&date=${row.original?.date}`}
                        className="font-medium text-blue-600 hover:text-blue-500"
                    >
                        {row.getValue('prohibited')}
                    </Link>
                );
            },
            enableHiding: false,
        },
        {
            accessorKey: 'total',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Total" />,
            enableHiding: false,
        },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="CDD process completion details" />
            <Heading title="CDD process completion details" />

            <div className="flex h-full flex-1 flex-col gap-4 lg:gap-8 overflow-x-auto">
                <Card className="xl:col-span-2">
                    <CardHeader className="relative">
                        <CardTitle>CDD process completion details</CardTitle>
                        <CardDescription>Add subtitle here, if needed.</CardDescription>
                    </CardHeader>
                    <CardContent className="px-2 pt-4 sm:px-6">
                        <Deferred data="completionLevel" fallback={<LoadingSkeleton />}>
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
                        </Deferred>
                    </CardContent>
                </Card>

                <Card>
                    <CardContent className="px-0">
                        <DataTable
                            data={completions}
                            columns={columns}
                            searchable
                            searchableColumn="id"
                            searchPlaceholder="Search"
                            pagination
                        />
                    </CardContent>
                </Card>
            </div>
        </AppLayout>
    );
}
