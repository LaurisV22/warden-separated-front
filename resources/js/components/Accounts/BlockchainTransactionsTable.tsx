import type { BlockchainTransaction } from '@/types';
import { Link } from '@inertiajs/react';
import { DataTableColumnHeader } from '@/components/DataTable/DataTableColumnHeader';
import { DataTable } from '@/components/DataTable/DataTable';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { ChevronRightIcon } from 'lucide-react';
import { format } from 'date-fns';
import { formatTransactionHash } from '@/lib/formatters';

interface BlockchainTransactionsTableProps {
    transactions: BlockchainTransaction[];
    entityType: 'individuals' | 'corporates';
    entityId: string;
    walletId: string;
}

export function BlockchainTransactionsTable({
    transactions,
    entityType,
    entityId,
    walletId,
}: BlockchainTransactionsTableProps) {
    const columns = [
        {
            accessorKey: 'tx_hash',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Transaction Hash" />,
            cell: ({ row }) => {
                const transaction = row.original as BlockchainTransaction;
                const txHash = transaction.tx_hash;

                return <div className="font-semibold text-foreground">{formatTransactionHash(txHash)}</div>;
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

                return (
                    <div className={`${
                        type === 'incoming' ? 'text-success-600' : 'text-error-600'
                    }`}>
                        {type === 'incoming' ? '+' : '-'}{parseFloat(amount)} {currency}
                    </div>
                );
            },
        },
        {
            accessorKey: 'gas_fee',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Gas Fee" />,
            cell: ({ row }) => {
                const gasFee = row.getValue('gas_fee') as string;
                const type = row.getValue('type') as string;
                const currency = row.original?.currency;

                if (type === 'incoming' || parseFloat(gasFee) === 0) {
                    return <span>—</span>;
                }

                return <div>{parseFloat(gasFee)} {currency}</div>;
            },
        },
        {
            accessorKey: 'confirmations',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Confirmations" />,
            cell: ({ row }) => {
                const confirmations = row.getValue('confirmations') as number;

                return (
                    <div className={`${
                        confirmations >= 6 ? 'text-success-600' : 'text-warning-600'
                    }`}>
                        {confirmations}
                    </div>
                );
            },
        },
        {
            accessorKey: 'balance_after',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Balance After" />,
            cell: ({ row }) => {
                const balanceAfter = row.getValue('balance_after') as string;
                const currency = row.original?.currency;

                return <div>{parseFloat(balanceAfter)} {currency}</div>;
            },
        },
        {
            id: 'actions',
            cell: ({ row }) => {
                const transaction = row.original as BlockchainTransaction;

                return (
                    <div className="-my-2 text-right">
                        <Button variant="tertiary" size="icon-sm" asChild>
                            <Link href={`/${entityType}/${entityId}/blockchain-wallets/${walletId}/transactions/${transaction.id}`}>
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
            searchableColumn="tx_hash"
            searchPlaceholder="Search"
            pagination
        />
    );
}
