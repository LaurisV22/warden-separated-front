import type { Account } from '@/types';
import { Link } from '@inertiajs/react';
import { DataTableColumnHeader } from '@/components/DataTable/DataTableColumnHeader';
import { DataTable } from '@/components/DataTable/DataTable';
import { Button } from '@/components/ui/button';
import { ChevronRightIcon } from 'lucide-react';
import { formatCryptoAddress } from '@/lib/formatters';

interface AccountsTableProps {
    accounts: Account[];
    entityType: 'individuals' | 'corporates';
    entityId: string;
}

export function AccountsTable({ accounts, entityType, entityId }: AccountsTableProps) {
    const columns = [
        {
            accessorKey: 'currency',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Currency" />,
            cell: ({ row }) => {
                const account = row.original as Account;

                return (
                    <div>
                        <div className="font-semibold text-foreground">{account.currency}</div>
                        <div>{account.name}</div>
                    </div>
                );
            },
            enableHiding: false,
        },
        {
            accessorKey: 'identifier',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Account Number" />,
            cell: ({ row }) => {
                const identifier = row.getValue('identifier') as string;
                const type = row.original?.type;

                if (type === 'crypto') {
                    return (
                        <span className="font-semibold text-foreground">
                            {formatCryptoAddress(identifier)}
                        </span>
                    );
                }

                return <span className="font-semibold text-foreground">{identifier}</span>;
            },
        },
        {
            accessorKey: 'turnover',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Turnover" />,
            cell: ({ row }) => {
                const turnover = row.getValue('turnover') as string;

                return <div>{parseFloat(turnover).toLocaleString()}</div>;
            },
        },
        {
            accessorKey: 'incoming_total',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Incoming" />,
            cell: ({ row }) => {
                const incoming = row.getValue('incoming_total') as string;

                return <div className="text-success-600">+{parseFloat(incoming).toLocaleString()}</div>;
            },
        },
        {
            accessorKey: 'outgoing_total',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Outgoing" />,
            cell: ({ row }) => {
                const outgoing = row.getValue('outgoing_total') as string;

                return <div className="text-error-600">-{parseFloat(outgoing).toLocaleString()}</div>;
            },
        },
        {
            accessorKey: 'balance',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Balance" />,
            cell: ({ row }) => {
                const balance = row.getValue('balance') as string;

                return <div>{parseFloat(balance).toLocaleString()}</div>;
            },
        },
        {
            id: 'actions',
            cell: ({ row }) => {
                const account = row.original as Account;
                const href = account.type === 'bank'
                    ? `/${entityType}/${entityId}/bank-accounts/${account.id}`
                    : `/${entityType}/${entityId}/blockchain-wallets/${account.id}`;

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
        <DataTable
            data={accounts}
            columns={columns}
            searchable
            searchableColumn="currency"
            searchPlaceholder="Search"
            pagination
        />
    );
}
