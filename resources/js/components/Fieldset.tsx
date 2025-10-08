import { cn } from '@/lib/utils';
import * as React from "react";
import * as LabelPrimitive from '@radix-ui/react-label';
import type { HTMLAttributes } from 'react';

export function FieldGroup({ className, ...props }: React.ComponentPropsWithoutRef<'div'>) {
    return <div data-slot="control" {...props} className={cn('grid gap-6', className)} />;
}

export function Field({ className, ...props }: React.ComponentPropsWithoutRef<'div'>) {
    return <div {...props} className={cn('grid gap-1.5', className)} />;
}

export function Label({ className, ...props }: React.ComponentProps<typeof LabelPrimitive.Root>) {
    return (
        <LabelPrimitive.Root
            data-slot="label"
            className={cn(
                "flex items-center gap-2 text-sm leading-none font-semibold select-none group-data-[disabled=true]:pointer-events-none group-data-[disabled=true]:opacity-50 peer-disabled:cursor-not-allowed peer-disabled:opacity-50",
                className
            )}
            {...props}
        />
    );
}

export function Description({ className, ...props }: React.ComponentPropsWithoutRef<'p'>) {
    return <p data-slot="description" {...props} className={cn('text-xs/4.5 text-gray-600 dark:text-white/40', className)} />;
}

export function ErrorMessage({ message, className = '', ...props }: HTMLAttributes<HTMLParagraphElement> & { message?: string }) {
    return message ? (
        <p {...props} className={cn('text-xs/4.5 text-error-600 dark:text-error-300', className)}>
            {message}
        </p>
    ) : null;
}
