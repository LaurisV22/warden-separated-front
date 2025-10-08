import { cn } from '@/lib/utils';
import { Link } from '@inertiajs/react';
import * as React from 'react';

function SubpagesList({ className, ...props }: React.ComponentProps<'nav'>) {
    return <nav className={cn('flex flex-wrap items-center gap-3', className)} {...props} />;
}

function SubpagesTrigger({ className, isActive, ...props }: React.ComponentProps<typeof Link> & { isActive?: boolean }) {
    // When server-side rendering, we only render the layout on the client...
    if (typeof window === 'undefined') {
        return null;
    }

    const currentPath = window.location.pathname;
    const active = isActive !== undefined ? isActive : currentPath.startsWith(props.href);

    return (
        <Link
            className={cn(
                'border-border rounded-3xl border border-solid bg-white px-3 py-2 text-sm leading-none hover:bg-gray-50',
                { 'bg-foreground hover:bg-foreground cursor-default text-white': active },
                className,
            )}
            {...props}
        />
    );
}

export { SubpagesList, SubpagesTrigger };
