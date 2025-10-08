import AppLayout from '@/Layouts/AppLayout';
import type { BreadcrumbItem } from '@/types';
import { Head, usePage } from '@inertiajs/react';
import { DataTableColumnHeader } from '@/components/DataTable/DataTableColumnHeader';
import { DataTable } from '@/components/DataTable/DataTable';
import { Card, CardContent } from '@/components/Card';
import { Badge } from '@/components/ui/badge';
import IndividualsLayout from '@/Layouts/Individuals/Layout';
import { TabNavigation } from '@/components/TabNavigation';
import { ArrowRightIcon } from 'lucide-react';
import { format } from 'date-fns';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Individuals',
        href: '/individuals',
    },
    {
        title: 'Sessions & History',
        href: '',
    },
];

export default function Index() {
    const { individual, histories } = usePage().props;

    const tabs = [
        {
            name: 'Sessions',
            href: `/individuals/${individual.id}/sessions`,
            current: false,
        },
        {
            name: 'History',
            href: `/individuals/${individual.id}/history`,
            current: true,
        },
    ];

    const riskLevels = [
        { value: 'low', label: 'Low', variant: 'success' },
        { value: 'medium', label: 'Medium', variant: 'warning' },
        { value: 'high', label: 'High', variant: 'destructive' },
        { value: 'critical', label: 'Critical', variant: 'destructive-inverted' },
    ];

    const columns = [
        {
            accessorKey: 'date',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Date" />,
            cell: ({ row }) => {
                const date = row.getValue('date');
                if (!date) return null;

                return <div>{format(new Date(date), 'dd.MM.yyyy')}</div>;
            },
        },
        {
            accessorKey: 'status',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Status" />,
            cell: ({ row }) => {
                const riskLevelFrom = riskLevels.find((riskLevel) => riskLevel.value === row.original?.risk_level_from);
                const riskLevelTo = riskLevels.find((riskLevel) => riskLevel.value === row.original?.risk_level_to);

                if (!riskLevelFrom && !riskLevelTo) {
                    return null;
                }

                const fromLabel = riskLevelFrom?.label ?? (row.original?.risk_level_from) ?? 'N/A';
                const toLabel = riskLevelTo?.label ?? (row.original?.risk_level_to) ?? 'N/A';

                return (
                    <div className="flex items-center gap-3">
                        {riskLevelFrom && (
                            <Badge variant={riskLevelFrom?.variant ?? 'secondary'}>{fromLabel}</Badge>
                        )}
                        {riskLevelFrom && riskLevelTo && <ArrowRightIcon className="size-4 text-gray-400" />}
                        {riskLevelTo && (
                            <Badge variant={riskLevelTo?.variant ?? 'secondary'}>{toLabel}</Badge>
                        )}
                    </div>
                );
            },
            enableSorting: false,
            enableHiding: false,
        },
        {
            accessorKey: 'description',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Details" />,
            enableHiding: false,
        },
        {
            accessorKey: 'user',
            header: ({ column }) => <DataTableColumnHeader column={column} title="User" />,
            cell: ({ row }) => {
                if (!row.original?.causer_type && !row.original?.causer_id) {
                    return 'Auto';
                }

                return (
                    <span>Todo</span>
                );
            },
            enableHiding: false,
        },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="History" />

            <IndividualsLayout individual={individual}>
                <Card>
                    <TabNavigation items={tabs} className="-mt-4" />

                    <CardContent className="px-0">
                        <DataTable
                            data={histories}
                            columns={columns}
                            searchable
                            searchableColumn="description"
                            searchPlaceholder="Search"
                            pagination
                        />
                    </CardContent>
                </Card>
            </IndividualsLayout>
        </AppLayout>
    );
}
