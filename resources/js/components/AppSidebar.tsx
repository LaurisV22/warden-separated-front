import { NavFooter } from '@/components/NavFooter';
import { NavMain } from '@/components/NavMain';
import { NavUser } from '@/components/NavUser';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { Link } from '@inertiajs/react';
import { Bell, ChartNoAxesColumn, FileText, LayoutGrid, List, Search, Settings, Users } from 'lucide-react';
import AppLogo from './AppLogo';
import { Separator } from '@/components/ui/separator';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
        icon: LayoutGrid,
    },
    {
        title: 'Clients',
        href: '/individuals',
        icon: Users,
        items: [
            {
                title: 'Individuals',
                href: '/individuals',
            },
            {
                title: 'Corporates',
                href: '/corporates',
            },
        ],
    },
    {
        title: 'KRI Monitoring',
        href: '/kri-monitoring',
        icon: ChartNoAxesColumn,
    },
    {
        title: 'Risk Indicator Alerts',
        href: '/404',
        icon: Bell,
        items: [
            {
                title: 'Submenu Item 1',
                href: '/404',
            },
            {
                title: 'Submenu Item 2',
                href: '/404',
            },
        ],
    },
    {
        title: 'Reports',
        href: '/404',
        icon: FileText,
    },
    {
        title: 'Internal Investigations',
        href: '/404',
        icon: Search,
        badgeCount: 10,
    },
    {
        title: 'Decision Log',
        href: '/404',
        icon: List,
    },
];

const footerNavItems: NavItem[] = [
    {
        title: 'Settings',
        href: '/404',
        icon: Settings,
    },
];

export function AppSidebar() {
    return (
        <Sidebar collapsible="icon" variant="inset" className="sidebar-gradient p-4">
            <SidebarHeader className="pt-5 pr-0 pb-6 pl-px">
                <SidebarMenu>
                    <SidebarMenuItem>
                        <Link href="/dashboard" className="flex flex-nowrap items-center" prefetch>
                            <AppLogo />
                        </Link>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={mainNavItems} />
            </SidebarContent>

            <SidebarFooter className="p-0">
                <NavFooter items={footerNavItems} className="mt-auto" />
                <Separator className="my-2 bg-primary" />
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
