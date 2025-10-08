import type { BankTransaction } from '@/types';
import { Link } from '@inertiajs/react';
import { DataTableColumnHeader } from '@/components/DataTable/DataTableColumnHeader';
import { DataTable } from '@/components/DataTable/DataTable';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { ChevronRightIcon } from 'lucide-react';
import { format } from 'date-fns';
import { formatTransactionAmount } from '@/lib/formatters';

interface BankTransactionsTableProps {
    transactions: BankTransaction[];
    entityType: 'individuals' | 'corporates';
    entityId: string;
    accountId: string;
}

export function BankTransactionsTable({
    transactions,
    entityType,
    entityId,
    accountId,
}: BankTransactionsTableProps) {
    const columns = [
        {
            accessorKey: 'transaction_id',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Transaction ID" />,
            cell: ({ row }) => {
                const transaction = row.original as BankTransaction;

                return <div className="font-semibold text-foreground">{transaction.transaction_id}</div>;
            },
        },
        {
            accessorKey: 'transaction_date',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Operation Date" />,
            cell: ({ row }) => {
                const date = row.getValue('transaction_date') as string;

                if (!date) {
                    return null;
                }

                return <div>{format(new Date(date), 'dd.MM.yyyy, HH:mm:ss')}</div>;
            },
        },
        {
            accessorKey: 'type',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Operation Type" />,
            cell: ({ row }) => {
                const type = row.getValue('type') as string;

                return (
                    <Badge variant={type === 'incoming' ? 'success' : 'destructive'}>
                        {type === 'incoming' ? 'Incoming' : 'Outgoing'}
                    </Badge>
                );
            },
        },
        {
            accessorKey: 'amount',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Amount" />,
            cell: ({ row }) => {
                const amount = row.getValue('amount') as string;
                const type = row.getValue('type') as string;
                const currency = row.original?.currency;

                return formatTransactionAmount(amount, type, currency);
            },
        },
        {
            accessorKey: 'balance_after',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Balance After" />,
            cell: ({ row }) => {
                const balanceAfter = row.getValue('balance_after') as string;
                const currency = row.original?.currency;

                return <div>{parseFloat(balanceAfter).toLocaleString()} {currency}</div>;
            },
        },
        {
            id: 'actions',
            cell: ({ row }) => {
                const transaction = row.original as BankTransaction;

                return (
                    <div className="-my-2 text-right">
                        <Button variant="tertiary" size="icon-sm" asChild>
                            <Link href={`/${entityType}/${entityId}/bank-accounts/${accountId}/transactions/${transaction.id}`}>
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
            data={transactions}
            columns={columns}
            searchable
            searchableColumn="transaction_id"
            searchPlaceholder="Search"
            pagination
        />
    );
}
