import { cn } from '@/lib/utils';
import { Link } from '@inertiajs/react';
import { ChevronRightIcon } from 'lucide-react';

export default function TextLink({ className = '', children, arrow = false, ...props }) {
    return (
        <Link
            className={cn(
                'text-primary decoration-primary hover:text-brand-700 flex items-center gap-2 text-sm font-semibold underline-offset-2 transition-colors duration-300 ease-out hover:underline hover:decoration-current! disabled:text-gray-400 dark:decoration-neutral-500',
                className,
            )}
            {...props}
        >
            {children}
            {arrow && <ChevronRightIcon className="size-5" />}
        </Link>
    );
}
