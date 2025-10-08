import * as Headless from '@headlessui/react';
import { cn } from '@/lib/utils';
import React, { forwardRef } from 'react';

export function InputGroup({ className, children }: React.ComponentPropsWithoutRef<'div'>) {
    return (
        <div
            data-slot="control"
            className={cn(
                'relative isolate block mt-1.5',
                'has-[[data-slot=icon]:first-child]:[&_input]:pl-10 has-[[data-slot=icon]:last-child]:[&_input]:pr-10',
                '*:data-[slot=icon]:pointer-events-none *:data-[slot=icon]:absolute *:data-[slot=icon]:top-2.5 *:data-[slot=icon]:z-10 *:data-[slot=icon]:size-5',
                '[&>[data-slot=icon]:first-child]:left-3 [&>[data-slot=icon]:last-child]:right-3',
                '*:data-[slot=icon]:text-gray-500 dark:*:data-[slot=icon]:text-zinc-400',
                '*:data-[slot=control]:mt-0 *:data-[slot=description]:mt-1.5',
                className
            )}
        >
            {children}
        </div>
    );
}

const dateTypes = ['date', 'datetime-local', 'month', 'time', 'week'];
type DateType = (typeof dateTypes)[number];

export const Input = forwardRef(function Input(
    {
        className,
        ...props
    }: {
        className?: string
        type?: 'email' | 'number' | 'password' | 'search' | 'tel' | 'text' | 'url' | DateType
    } & Omit<Headless.InputProps, 'as' | 'className'>,
    ref: React.ForwardedRef<HTMLInputElement>
) {
    return (
        <div
            data-slot="control"
            className={cn(
                // Basic layout
                'relative block w-full mt-1.5',
                // Background color + shadow applied to inset pseudo element, so shadow blends with border in light mode
                'before:absolute before:inset-px before:rounded-[calc(var(--radius-md)-1px)] before:bg-white',
                // Background color is moved to control and shadow is removed in dark mode so hide `before` pseudo
                'dark:before:hidden',
                // Focus ring
                'after:pointer-events-none after:absolute after:inset-0 after:rounded-md after:ring-transparent not-has-data-invalid:after:ring-inset sm:focus-within:after:ring-2 sm:focus-within:after:ring-primary',
                // Disabled state
                'has-data-disabled:opacity-50 has-data-disabled:before:bg-zinc-950/5 has-data-disabled:before:shadow-none',
                // Invalid state
                'has-data-invalid:focus-within:after:shadow-error-300 sm:has-data-invalid:focus-within:after:ring-4 sm:has-data-invalid:focus-within:after:ring-[#FEE4E2]',
                className
            )}
        >
            <Headless.Input
                ref={ref}
                {...props}
                className={cn([
                    // Date classes
                    props.type &&
                    dateTypes.includes(props.type) && [
                      '[&::-webkit-datetime-edit-fields-wrapper]:p-0',
                      '[&::-webkit-date-and-time-value]:min-h-[1.5em]',
                      '[&::-webkit-datetime-edit]:inline-flex',
                      '[&::-webkit-datetime-edit]:p-0',
                      '[&::-webkit-datetime-edit-year-field]:p-0',
                      '[&::-webkit-datetime-edit-month-field]:p-0',
                      '[&::-webkit-datetime-edit-day-field]:p-0',
                      '[&::-webkit-datetime-edit-hour-field]:p-0',
                      '[&::-webkit-datetime-edit-minute-field]:p-0',
                      '[&::-webkit-datetime-edit-second-field]:p-0',
                      '[&::-webkit-datetime-edit-millisecond-field]:p-0',
                      '[&::-webkit-datetime-edit-meridiem-field]:p-0',
                    ],
                    // Basic layout
                    'relative block w-full appearance-none rounded-md px-3 py-2 h-10',
                    // Typography
                    'text-base/6 text-foreground placeholder:text-gray-400 dark:text-white',
                    // Border
                    'border border-border data-hover:border-primary dark:border-white/10 dark:data-hover:border-white/20',
                    // Background color
                    'bg-white dark:bg-white/5',
                    // Hide default focus styles
                    'focus:outline-hidden',
                    // Invalid state
                    'data-invalid:border-error-300 data-invalid:data-hover:border-error-300 dark:data-invalid:border-error-300 dark:data-invalid:data-hover:border-error-300',
                    // Disabled state
                    'data-disabled:border-border data-disabled:bg-gray-50 data-disabled:text-gray-400 dark:data-disabled:border-white/15 dark:data-disabled:bg-white/2.5 dark:data-hover:data-disabled:border-white/15',
                    // System icons
                    'dark:scheme-dark',
                ])}
            />
        </div>
    );
});
