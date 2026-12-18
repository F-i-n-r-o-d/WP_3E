import { Link } from '@inertiajs/react';
import {
    Bookmark,
    Crosshair,
    Gauge,
    LayoutGrid,
    SlidersHorizontal,
} from 'lucide-react';
import AppLogo from '@/components/app-logo';
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard, home, sensitivity } from '@/routes';
import { index as savedCrosshairs } from '@/routes/crosshairs';
import { index as savedSetups } from '@/routes/sensitivity-setups';
import type { NavItem } from '@/types';

const accountNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'My crosshairs',
        href: savedCrosshairs(),
        icon: Bookmark,
    },
    {
        title: 'My sensitivities',
        href: savedSetups(),
        icon: SlidersHorizontal,
    },
];

const toolNavItems: NavItem[] = [
    {
        title: 'Crosshair',
        href: home(),
        icon: Crosshair,
    },
    {
        title: 'Sensitivity',
        href: sensitivity(),
        icon: Gauge,
    },
];

export function AppSidebar() {
    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href={dashboard()} prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain label="Account" items={accountNavItems} />
                <NavMain label="Tools" items={toolNavItems} />
            </SidebarContent>

            <SidebarFooter>
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
