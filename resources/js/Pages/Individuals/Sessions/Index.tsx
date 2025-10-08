import AppLayout from '@/Layouts/AppLayout';
import type { BreadcrumbItem } from '@/types';
import { Head, usePage } from '@inertiajs/react';
import { DataTableColumnHeader } from '@/components/DataTable/DataTableColumnHeader';
import { DataTable } from '@/components/DataTable/DataTable';
import { Card, CardContent } from '@/components/Card';
import IndividualsLayout from '@/Layouts/Individuals/Layout';
import { TabNavigation } from '@/components/TabNavigation';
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
    const { individual, sessions } = usePage().props;

    const tabs = [
        {
            name: 'Sessions',
            href: `/individuals/${individual.id}/sessions`,
            current: true,
        },
        {
            name: 'History',
            href: `/individuals/${individual.id}/history`,
            current: false,
        },
    ];

    const columns = [
        {
            accessorKey: 'date',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Date" />,
            cell: ({ row }) => {
                const date = row.getValue('date');
                if (!date) return null;

                return <div>{format(new Date(date), 'dd.MM.yyyy, HH:mm:ss')}</div>;
            },
        },
        {
            accessorKey: 'ip_address',
            header: ({ column }) => <DataTableColumnHeader column={column} title="IP" />,
            enableHiding: false,
        },
        {
            accessorKey: 'location',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Location" />,
            enableHiding: false,
        },
        {
            accessorKey: 'user_agent',
            header: ({ column }) => <DataTableColumnHeader column={column} title="User Agent" />,
            enableHiding: false,
        },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Sessions" />

            <IndividualsLayout individual={individual}>
                <Card>
                    <TabNavigation items={tabs} className="-mt-4" />

                    <CardContent className="px-0">
                        <DataTable
                            data={sessions}
                            columns={columns}
                            searchable
                            searchableColumn="location"
                            searchPlaceholder="Search"
                            pagination
                        />
                    </CardContent>
                </Card>
            </IndividualsLayout>
        </AppLayout>
    );
}
