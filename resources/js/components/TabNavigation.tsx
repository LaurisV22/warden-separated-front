import { Link } from '@inertiajs/react';
import { cn } from '@/lib/utils';

export type TabNavigationItem = {
    name: string;
    href: string;
    current?: boolean;
};

type TabNavigationProps = {
    items: TabNavigationItem[];
    className?: string;
};

export function TabNavigation({ items, className }: TabNavigationProps) {
    return (
        <div className={cn('border-b border-gray-200', className)}>
            <nav aria-label="Tab navigation" className="-mb-px flex px-6">
                {items.map((item) => (
                    <Link
                        key={item.name}
                        href={item.href}
                        className={cn(
                            'border-b-2 p-3 text-sm whitespace-nowrap',
                            item.current
                                ? 'font-bold border-primary text-primary'
                                : 'border-transparent text-gray-600 hover:text-primary'
                        )}
                        aria-current={item.current ? 'page' : undefined}
                    >
                        {item.name}
                    </Link>
                ))}
            </nav>
        </div>
    );
}
