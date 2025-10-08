import AppLayout from '@/Layouts/AppLayout';
import type { BreadcrumbItem, Corporate } from '@/types';
import { Head, Link } from '@inertiajs/react';
import { DataTableColumnHeader } from '@/components/DataTable/DataTableColumnHeader';
import { DataTable } from '@/components/DataTable/DataTable';
import { Card, CardContent } from '@/components/Card';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Corporates',
        href: '/corporates',
    },
];

interface Props {
    corporates: Corporate[];
}

export default function Index({ corporates }: Props) {
    const columns = [
        {
            accessorKey: 'name',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Name" />,
            cell: ({ row }) => {
                const corporate = row.original as Corporate;

                return (
                    <Link
                        href={`/corporates/${corporate.id}/customer-status`}
                        className="font-medium text-blue-600 hover:text-blue-500"
                    >
                        {corporate.name}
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
            accessorKey: 'legal_name',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Legal Name" />,
            cell: ({ row }) => {
                const legalName = row.getValue('legal_name');
                return legalName ? <div>{legalName}</div> : <div className="text-gray-400">—</div>;
            },
        },
        {
            accessorKey: 'registration_number',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Registration Number" />,
        },
        {
            accessorKey: 'tax_id',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Tax ID" />,
            cell: ({ row }) => {
                const taxId = row.getValue('tax_id');
                return taxId ? <div>{taxId}</div> : <div className="text-gray-400">—</div>;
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
        {
            accessorKey: 'industry',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Industry" />,
            cell: ({ row }) => {
                const industry = row.getValue('industry');
                return industry ? <div>{industry}</div> : <div className="text-gray-400">—</div>;
            },
        },
        {
            accessorKey: 'country_of_incorporation',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Country" />,
            cell: ({ row }) => {
                const country = row.getValue('country_of_incorporation');
                return country ? <div>{country}</div> : <div className="text-gray-400">—</div>;
            },
        },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Corporates" />

            <Card>
                <CardContent className="px-0">
                    <DataTable
                        data={corporates}
                        columns={columns}
                        searchable
                        searchableColumn="name"
                        searchPlaceholder="Search corporates"
                        pagination
                    />
                </CardContent>
            </Card>
        </AppLayout>
    );
}
