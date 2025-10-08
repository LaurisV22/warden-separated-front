import { cn } from '@/lib/utils';
import * as React from 'react';

export function DescriptionList({ className, ...props }: React.ComponentPropsWithoutRef<'dl'>) {
    return <dl className={cn('grid grid-cols-1 text-sm sm:grid-cols-[min(50%,--spacing(80))_auto] lg:text-base', className)} {...props} />;
}

export function DescriptionTerm({ className, ...props }: React.ComponentPropsWithoutRef<'dt'>) {
    return (
        <dt
            className={cn('text-muted-foreground col-start-1 pt-2 first-of-type:pt-0 last-of-type:pb-0 sm:py-2 dark:text-zinc-400', className)}
            {...props}
        />
    );
}

export function DescriptionDetails({ className, ...props }: React.ComponentPropsWithoutRef<'dd'>) {
    return <dd className={cn('pt-1 pb-2 break-all first-of-type:pt-0 last-of-type:pb-0 sm:py-2 dark:text-white', className)} {...props} />;
}
