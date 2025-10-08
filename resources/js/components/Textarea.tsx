import * as Headless from '@headlessui/react';
import { cn } from '@/lib/utils';
import React, { forwardRef } from 'react';

export const Textarea = forwardRef(function Textarea(
    {
        className,
        resizable = false,
        ...props
    }: { className?: string; resizable?: boolean } & Omit<Headless.TextareaProps, 'as' | 'className'>,
    ref: React.ForwardedRef<HTMLTextAreaElement>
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
            <Headless.Textarea
                ref={ref}
                {...props}
                className={cn(
                    // Basic layout
                    'relative block h-full w-full appearance-none rounded-md px-3 py-2',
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
                    // Resizable
                    resizable ? 'resize-y' : 'resize-none'
                )}
            />
        </div>
    );
});
