import AppLayout from '@/Layouts/AppLayout';
import type { BreadcrumbItem, Individual } from '@/types';
import { Head, Link } from '@inertiajs/react';
import { DataTableColumnHeader } from '@/components/DataTable/DataTableColumnHeader';
import { DataTable } from '@/components/DataTable/DataTable';
import { Card, CardContent } from '@/components/Card';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Individuals',
        href: '/individuals',
    },
];

interface Props {
    individuals: Individual[];
}

export default function Index({ individuals }: Props) {
    const columns = [
        {
            accessorKey: 'name',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Name" />,
            cell: ({ row }) => {
                const individual = row.original as Individual;
                const fullName = [individual.name, individual.middle_name, individual.surname]
                    .filter(Boolean)
                    .join(' ');

                return (
                    <Link
                        href={`/individuals/${individual.id}/customer-status`}
                        className="font-medium text-blue-600 hover:text-blue-500"
                    >
                        {fullName}
                    </Link>
                );
            },
            enableHiding: false,
        },
        {
            accessorKey: 'customer_id',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Customer ID" />,
            enableHiding: false,
        },
        {
            accessorKey: 'username',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Username" />,
            cell: ({ row }) => {
                const username = row.getValue('username');
                return username ? <div>{username}</div> : <div className="text-gray-400">—</div>;
            },
        },
        {
            accessorKey: 'email',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Email" />,
            cell: ({ row }) => {
                const email = row.getValue('email');
                return email ? <div>{email}</div> : <div className="text-gray-400">—</div>;
            },
        },
        {
            accessorKey: 'phone',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Phone" />,
            cell: ({ row }) => {
                const phone = row.getValue('phone');
                return phone ? <div>{phone}</div> : <div className="text-gray-400">—</div>;
            },
        },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Individuals" />

            <Card>
                <CardContent className="px-0">
                    <DataTable
                        data={individuals}
                        columns={columns}
                        searchable
                        searchableColumn="name"
                        searchPlaceholder="Search individuals"
                        pagination
                    />
                </CardContent>
            </Card>
        </AppLayout>
    );
}
