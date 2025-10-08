import { AppContent } from '@/components/AppContent';
import { AppShell } from '@/components/AppShell';
import { AppSidebar } from '@/components/AppSidebar';
import { AppSidebarHeader } from '@/components/AppSidebarHeader';
import { SidebarTrigger } from '@/components/ui/sidebar';
import { type BreadcrumbItem } from '@/types';
import { type PropsWithChildren } from 'react';

export default function AppSidebarLayout({ children, breadcrumbs = [] }: PropsWithChildren<{ breadcrumbs?: BreadcrumbItem[] }>) {
    return (
        <AppShell variant="sidebar">
            <AppSidebar />
            <AppContent
                className="overflow-x-hidden m-2 md:peer-data-[variant=inset]:m-6 md:peer-data-[variant=inset]:ml-6 md:peer-data-[variant=inset]:rounded-none md:peer-data-[variant=inset]:shadow-none md:peer-data-[variant=inset]:peer-data-[state=collapsed]:ml-6 lg:peer-data-[variant=inset]:m-10 lg:peer-data-[variant=inset]:peer-data-[state=collapsed]:ml-10 xl:peer-data-[variant=inset]:m-16 xl:peer-data-[variant=inset]:peer-data-[state=collapsed]:ml-16"
                variant="sidebar"
            >
                <SidebarTrigger className="-ml-1" />
                <AppSidebarHeader breadcrumbs={breadcrumbs} />
                {children}
            </AppContent>
        </AppShell>
    );
}
