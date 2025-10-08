'use client';

import * as React from 'react';

import {
    ColumnDef,
    ColumnFiltersState,
    SortingState,
    VisibilityState,
    flexRender,
    getCoreRowModel,
    getFilteredRowModel,
    getPaginationRowModel,
    getSortedRowModel,
    useReactTable,
} from '@tanstack/react-table';

import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';

import { DataTablePagination } from '@/components/DataTable/DataTablePagination';
import { DataTableToolbar } from '@/components/DataTable/DataTableToolbar';
import { EmptyStateIllustration } from '@/components/DataTable/EmptyStateIllustration';

import { FilterConfig } from './DataTableToolbar';

interface DataTableProps<TData, TValue> {
    columns: ColumnDef<TData, TValue>[];
    data: TData[];
    searchable?: boolean;
    searchableColumn?: string;
    searchPlaceholder?: string;
    filters?: FilterConfig[];
    pagination?: boolean;
    emptyStateTitle?: string;
    emptyStateDescription?: string;
    noResultsTitle?: string;
    noResultsDescription?: string;
}

export function DataTable<TData, TValue>({
    columns,
    data,
    searchable = false,
    searchableColumn,
    searchPlaceholder,
    filters = [],
    pagination = false,
    emptyStateTitle = 'No data to display',
    emptyStateDescription = "Data will appear here once it's available.",
    noResultsTitle = 'No results found',
    noResultsDescription = 'Try adjusting your search or filter criteria.',
}: DataTableProps<TData, TValue>) {
    const [columnFilters, setColumnFilters] = React.useState<ColumnFiltersState>([]);
    const [columnVisibility, setColumnVisibility] = React.useState<VisibilityState>({});
    const [sorting, setSorting] = React.useState<SortingState>([]);
    const [rowSelection, setRowSelection] = React.useState({});

    // If searchable is true but no specific column is provided, use the first column
    const effectiveSearchableColumn = searchable && !searchableColumn ? (columns[0]?.accessorKey as string) : searchableColumn;

    const table = useReactTable({
        data,
        columns,
        state: {
            columnFilters,
            columnVisibility,
            sorting,
            rowSelection,
        },
        onSortingChange: setSorting,
        onColumnFiltersChange: setColumnFilters,
        onColumnVisibilityChange: setColumnVisibility,
        onRowSelectionChange: setRowSelection,
        getCoreRowModel: getCoreRowModel(),
        getFilteredRowModel: getFilteredRowModel(),
        getSortedRowModel: getSortedRowModel(),
        getPaginationRowModel: getPaginationRowModel(),
    });

    // Check if filters are applied (search or column filters)
    const hasActiveFilters = columnFilters.length > 0;
    const hasData = data.length > 0;
    const hasFilteredResults = table.getRowModel().rows?.length > 0;

    // Determine which empty state to show
    const getEmptyStateContent = () => {
        if (!hasData) {
            return {
                title: emptyStateTitle,
                description: emptyStateDescription,
            };
        } else if (hasData && !hasFilteredResults && hasActiveFilters) {
            return {
                title: noResultsTitle,
                description: noResultsDescription,
            };
        } else {
            return {
                title: emptyStateTitle,
                description: emptyStateDescription,
            };
        }
    };

    const emptyStateContent = getEmptyStateContent();

    return (
        <div className="flex flex-col gap-4 px-6">
            <DataTableToolbar table={table} searchableColumn={effectiveSearchableColumn} searchPlaceholder={searchPlaceholder} filters={filters} />

            <div className="-mx-6 border-t border-b border-gray-200">
                <Table className="text-muted-foreground text-sm">
                    <TableHeader className="bg-gray-50">
                        {table.getHeaderGroups().map((headerGroup) => (
                            <TableRow key={headerGroup.id} className="border-gray-200 hover:bg-gray-50 data-[state=selected]:bg-gray-50">
                                {headerGroup.headers.map((header) => {
                                    return (
                                        <TableHead key={header.id} colSpan={header.colSpan} className="h-11 px-6 text-xs font-semibold">
                                            {header.isPlaceholder ? null : flexRender(header.column.columnDef.header, header.getContext())}
                                        </TableHead>
                                    );
                                })}
                            </TableRow>
                        ))}
                    </TableHeader>
                    <TableBody>
                        {table.getRowModel().rows?.length ? (
                            table.getRowModel().rows.map((row) => (
                                <TableRow
                                    key={row.id}
                                    data-state={row.getIsSelected() && 'selected'}
                                    className="border-gray-200 hover:bg-gray-50 data-[state=selected]:bg-gray-50"
                                >
                                    {row.getVisibleCells().map((cell) => (
                                        <TableCell key={cell.id} className="p-5.5 px-6">
                                            {flexRender(cell.column.columnDef.cell, cell.getContext())}
                                        </TableCell>
                                    ))}
                                </TableRow>
                            ))
                        ) : (
                            <TableRow className="hover:bg-transparent">
                                <TableCell colSpan={columns.length} className="py-20 text-center">
                                    <EmptyStateIllustration className="mx-auto" />

                                    <div className="text-foreground text-base font-bold">{emptyStateContent.title}</div>
                                    <div className="mt-2">{emptyStateContent.description}</div>
                                </TableCell>
                            </TableRow>
                        )}
                    </TableBody>
                </Table>
            </div>

            {pagination && <DataTablePagination table={table} />}
        </div>
    );
}
