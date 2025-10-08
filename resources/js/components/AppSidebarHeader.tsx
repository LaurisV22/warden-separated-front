import { Breadcrumbs } from '@/components/Breadcrumbs';
import { type BreadcrumbItem as BreadcrumbItemType } from '@/types';

export function AppSidebarHeader({ breadcrumbs = [] }: { breadcrumbs?: BreadcrumbItemType[] }) {
    return (
        <header className="mb-2 flex shrink-0 items-center gap-2 transition-[width,height] ease-linear">
            <Breadcrumbs breadcrumbs={breadcrumbs} />
        </header>
    );
}
