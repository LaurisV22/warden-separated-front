import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/components/ui/collapsible';
import {
    SidebarGroup,
    SidebarMenu,
    SidebarMenuBadge,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarMenuSub,
    SidebarMenuSubButton,
    SidebarMenuSubItem,
} from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/react';
import { ChevronDown } from 'lucide-react';

export function NavMain({ items = [] }: { items: NavItem[] }) {
    const page = usePage();
    return (
        <SidebarGroup className="px-0 py-0">
            <SidebarMenu>
                {items.map((item) => {
                    const hasSubItems = item.items && item.items.length > 0;

                    // Check if any of the subitems is active
                    const isAnySubItemActive = hasSubItems ? item.items?.some((subItem) => page.url.startsWith(subItem.href)) : false;

                    return hasSubItems ? (
                        <Collapsible key={item.title} asChild defaultOpen={isAnySubItemActive} className="group/collapsible">
                            <SidebarMenuItem>
                                <CollapsibleTrigger asChild>
                                    <SidebarMenuButton
                                        isActive={isAnySubItemActive}
                                        tooltip={{ children: item.title }}
                                        className="h-10 px-3 text-base group-data-[collapsible=icon]:h-10! group-data-[collapsible=icon]:w-12! group-data-[collapsible=icon]:px-3! [&>svg]:size-6"
                                    >
                                        {item.icon && <item.icon />}
                                        <span className="whitespace-nowrap group-data-[collapsible=icon]:invisible">{item.title}</span>
                                        <ChevronDown className="ml-auto transition-transform duration-200 group-data-[state=open]/collapsible:-rotate-180" />
                                    </SidebarMenuButton>
                                </CollapsibleTrigger>
                                <CollapsibleContent>
                                    <SidebarMenuSub className="border-l-0">
                                        {item.items?.map((subItem) => (
                                            <SidebarMenuSubItem key={subItem.title}>
                                                <SidebarMenuSubButton asChild isActive={page.url.startsWith(subItem.href)} className="h-10 px-3 text-base">
                                                    <Link href={subItem.href} prefetch>
                                                        <span>{subItem.title}</span>
                                                    </Link>
                                                </SidebarMenuSubButton>
                                            </SidebarMenuSubItem>
                                        ))}
                                    </SidebarMenuSub>
                                </CollapsibleContent>
                            </SidebarMenuItem>
                        </Collapsible>
                    ) : (
                        <SidebarMenuItem key={item.title}>
                            <SidebarMenuButton
                                asChild
                                isActive={page.url.startsWith(item.href)}
                                tooltip={{ children: item.title }}
                                className="h-10 px-3 text-base group-data-[collapsible=icon]:h-10! group-data-[collapsible=icon]:w-12! group-data-[collapsible=icon]:px-3! [&>svg]:size-6"
                            >
                                <Link href={item.href} prefetch>
                                    {item.icon && <item.icon />}
                                    <span className="group-data-[collapsible=icon]:invisible">{item.title}</span>
                                </Link>
                            </SidebarMenuButton>

                            {item.badgeCount && (
                                <SidebarMenuBadge className="bg-brand-50 text-brand-700 peer-hover/menu-button:text-brand-700 peer-data-[active=true]/menu-button:text-brand-700 right-3 mt-1 px-2 font-semibold normal-nums">
                                    {item.badgeCount}
                                </SidebarMenuBadge>
                            )}
                        </SidebarMenuItem>
                    );
                })}
            </SidebarMenu>
        </SidebarGroup>
    );
}
