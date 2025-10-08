import { DataTable } from '@/components/DataTable/DataTable';
import { DataTableColumnHeader } from '@/components/DataTable/DataTableColumnHeader';
import { usePage } from '@inertiajs/react';
import { CheckCircle, Circle, CircleOff, Timer } from 'lucide-react';

export function DashboardTable() {
    const { tableData } = usePage().props;

    const statuses = [
        {
            value: 'pending',
            label: 'Pending',
            icon: Circle,
        },
        {
            value: 'processing',
            label: 'Processing',
            icon: Timer,
        },
        {
            value: 'done',
            label: 'Done',
            icon: CheckCircle,
        },
        {
            value: 'failure',
            label: 'Failure',
            icon: CircleOff,
        },
    ];

    const columns = [
        {
            accessorKey: 'email',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Email" />,
            cell: ({ row }) => <div className="text-foreground font-semibold">{row.getValue('email')}</div>,
        },
        {
            accessorKey: 'status',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Status" />,
            cell: ({ row }) => {
                const status = statuses.find((status) => status.value === row.getValue('status'));

                if (!status) {
                    return null;
                }

                return (
                    <div className="flex w-[100px] items-center gap-2">
                        {status.icon && <status.icon className="text-muted-foreground size-4" />}
                        <span>{status.label}</span>
                    </div>
                );
            },
            filterFn: (row, id, value) => {
                return value.includes(row.getValue(id));
            },
            enableSorting: false,
            enableHiding: false,
        },
        {
            accessorKey: 'amount',
            header: ({ column }) => <DataTableColumnHeader column={column} title="Amount" />,
            enableHiding: false,
        },
    ];

    return (
        <DataTable
            data={tableData}
            columns={columns}
            searchable
            searchableColumn="email"
            searchPlaceholder="Filter emails..."
            filters={[
                {
                    column: 'status',
                    title: 'Status',
                    options: statuses,
                },
            ]}
            pagination
        />
    );
}
