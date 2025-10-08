'use client';

import { Table } from '@tanstack/react-table';
import { SearchIcon, X } from 'lucide-react';

import { DataTableViewOptions } from '@/components/DataTable/DataTableViewOptions';
import { Button } from '@/components/ui/button';
import { Input, InputGroup } from '@/components/Input';
import { DataTableFacetedFilter } from './DataTableFacetedFilter';

export interface FilterOption {
    value: string;
    label: string;
    icon?: React.ComponentType<{ className?: string }>;
}

export interface FilterConfig {
    column: string;
    title: string;
    options: FilterOption[];
}

interface DataTableToolbarProps<TData> {
    table: Table<TData>;
    searchableColumn?: string;
    searchPlaceholder?: string;
    filters?: FilterConfig[];
}

export function DataTableToolbar<TData>({ table, searchableColumn, searchPlaceholder = 'Filter...', filters = [] }: DataTableToolbarProps<TData>) {
    const isFiltered = table.getState().columnFilters.length > 0;

    return (
        <div className="flex items-center justify-between">
            <div className="flex flex-1 items-center gap-2">
                {searchableColumn && table.getColumn(searchableColumn) && (
                    <InputGroup className="mt-0">
                        <SearchIcon data-slot="icon" />
                        <Input
                            placeholder={searchPlaceholder}
                            value={(table.getColumn(searchableColumn)?.getFilterValue() as string) ?? ''}
                            onChange={(event) => table.getColumn(searchableColumn)?.setFilterValue(event.target.value)}
                            className="w-[150px] lg:w-[250px]"
                        />
                    </InputGroup>
                )}

                {filters.map((filter) => {
                    const column = table.getColumn(filter.column);
                    if (!column) return null;

                    return <DataTableFacetedFilter key={filter.column} column={column} title={filter.title} options={filter.options} />;
                })}

                {isFiltered && (
                    <Button variant="tertiary" onClick={() => table.resetColumnFilters()}>
                        Reset
                        <X />
                    </Button>
                )}
            </div>
            <div className="flex items-center gap-2">
                <DataTableViewOptions table={table} />
                {/*<Button size="sm">Add Task</Button>*/}
            </div>
        </div>
    );
}
