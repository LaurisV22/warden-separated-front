import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/Card';
import Heading from '@/components/Heading';
import { Skeleton } from '@/components/ui/skeleton';
import AppLayout from '@/Layouts/AppLayout';
import { Deferred, Head, Link } from '@inertiajs/react';
import type { BreadcrumbItem } from '@/types';
import { DataTableColumnHeader } from '@/components/DataTable/DataTableColumnHeader';
import { DataTable } from '@/components/DataTable/DataTable';
import { ChartBarStacked } from '@/components/Charts/ChartBarStacked';
import type { ChartDataPoint, ClassificationData } from '@/types/kri-monitoring';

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
    classificationsBasedOnRiskLevels: ChartDataPoint[];
    classifications: ClassificationData[];
}

export default function RiskLevelsClassifications({ classificationsBasedOnRiskLevels, classifications }: Props) {
    const columns = [
        {
            accessorKey: 'id',
            header: ({ column }) => <DataTableColumnHeader column={column} title="No" />,
        },
        {
            accessorKey: 'classification',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Classification" />,
            cell: ({ row }) => {
                return <div className="font-semibold text-foreground">{row.getValue('classification')}</div>;
            },
            enableHiding: false,
        },
        {
            accessorKey: 'private',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Private customers" />,
            cell: ({ row }) => {
                const classificationType = row.original.classification_type;
                return (
                    <Link
                        href={`/kri-monitoring/cdd/classification/individuals?type=${classificationType}`}
                        className="font-medium text-blue-600 hover:text-blue-500"
                    >
                        {row.getValue('private')}
                    </Link>
                );
            },
            enableHiding: false,
        },
        {
            accessorKey: 'company',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Corporate customers" />,
            cell: ({ row }) => {
                const classificationType = row.original.classification_type;
                return (
                    <Link
                        href={`/kri-monitoring/cdd/classification/corporates?type=${classificationType}`}
                        className="font-medium text-blue-600 hover:text-blue-500"
                    >
                        {row.getValue('company')}
                    </Link>
                );
            },
            enableHiding: false,
        },
        {
            accessorKey: 'total',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Total customers" />,
            enableHiding: false,
        },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Customers classifications based on risk levels" />
            <Heading title="Customers classifications based on risk levels" />

            <div className="flex h-full flex-1 flex-col gap-4 lg:gap-8 overflow-x-auto">
                <Card>
                    <CardHeader className="relative">
                        <CardTitle>Customers classifications based on risk levels</CardTitle>
                        <CardDescription>Total classifications over the last 30 days.</CardDescription>
                    </CardHeader>
                    <CardContent className="px-2 pt-4 sm:px-6">
                        <Deferred data="classificationsBasedOnRiskLevels" fallback={<LoadingSkeleton />}>
                            <ChartBarStacked
                                data={classificationsBasedOnRiskLevels}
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
                            data={classifications}
                            columns={columns}
                            searchable
                            searchableColumn="classification"
                            searchPlaceholder="Search"
                            pagination
                        />
                    </CardContent>
                </Card>
            </div>
        </AppLayout>
    );
}
