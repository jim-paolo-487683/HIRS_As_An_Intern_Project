<script setup lang="ts">
import NavMain from '@/components/NavMain.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppLogo from './AppLogo.vue';
import OrganizationSwitcher from './OrganizationSwitcher.vue';

import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarRail,
} from '@/components/ui/sidebar';

import {
    BriefcaseBusiness,
    Command,
    HeartPulse,
    Inbox,
    MessageSquareWarning,
    NotebookText,
    Settings2,
    ShieldBan,
    User,
    Users,
} from 'lucide-vue-next';

import { employees } from '@/routes';

import { leave_requests, offboarding } from '@/routes';

import { useRolePermissionFeatureViewer } from '@/lib/use-role-permission-viewer';

const page = usePage();
const auth = page.props.auth;

const permissionStore = useRolePermissionFeatureViewer();

if (auth.user) {
    permissionStore.setUser(auth.user);
}

const hasEmployeeInActiveOrg = computed(
    () => page.props.auth.has_employee_in_active_org,
);

console.log(auth.user);

/* ---------------- Sidebar Data ---------------- */
const sidebarData = {
    navMain: [
        /* ---------------- Employee Self-Service ---------------- */
        {
            title: 'Employee Self-Service',
            icon: User,
            items: [
                {
                    title: 'My Profile',
                    href: '/myinfo',
                    allowedFeatures: ['my_info'],
                    allowedPermissions: ['view'],
                    requireEmployee: true, // ⭐ ADD THIS
                },
                {
                    title: 'My Requests',
                    href: '/myrequests',
                    allowedFeatures: ['my_requests'],
                    allowedPermissions: ['view'],
                    requireEmployee: true, // ⭐ ADD THIS
                },
            ],
        },

        /* ---------------- Dashboard ---------------- */
        {
            title: 'Dashboard',
            icon: Command,
            items: [
                {
                    title: 'Overview',
                    href: '/dashboard',
                    allowedFeatures: ['dashboard'],
                    allowedPermissions: ['view'],
                },
            ],
        },

        /* ---------------- People ---------------- */
        {
            title: 'People',
            icon: Users,
            items: [
                {
                    title: 'Employees',
                    href: employees(),
                    allowedFeatures: ['employees'],
                    allowedPermissions: ['view'],
                },
                {
                    title: 'Attendance',
                    href: '/attendance',
                    allowedFeatures: ['attendance'],
                    allowedPermissions: ['view'],
                },
                {
                    title: 'Accountability',
                    href: '/people/accountability',
                    allowedFeatures: ['accountability'],
                    allowedPermissions: ['view'],
                },
                {
                    title: '201 Files',
                    href: '/people/201files',
                    allowedFeatures: ['201_files'],
                    allowedPermissions: ['view'],
                },
                {
                    title: 'Offboarding',
                    href: offboarding(),
                    allowedFeatures: ['201_files'],
                    allowedPermissions: ['view'],
                },
            ],
        },

        /* ---------------- Hiring ---------------- */
        {
            title: 'Hiring',
            icon: BriefcaseBusiness,
            items: [
                {
                    title: 'Position Postings',
                    href: '/hiring',
                    allowedFeatures: ['hiring_positions'],
                    allowedPermissions: ['view'],
                },
            ],
        },

        /* ---------------- Assets ---------------- */
        {
            title: 'Assets',
            icon: NotebookText,
            items: [
                {
                    title: 'Assets',
                    href: '/assets',
                    allowedFeatures: ['assets'],
                    allowedPermissions: ['view'],
                },
            ],
        },

        /* ---------------- Health Info ---------------- */
        {
            title: 'Health Info',
            icon: HeartPulse,
            items: [
                {
                    title: 'Health Records',
                    href: '/health-records',
                    allowedFeatures: ['health_records'],
                    allowedPermissions: ['view'],
                },
            ],
        },

        /* ---------------- Requests ---------------- */
        {
            title: 'Requests',
            icon: Inbox,
            items: [
                {
                    title: 'Leave Requests',
                    href: leave_requests(),
                    allowedFeatures: ['leave_requests'],
                    allowedPermissions: ['view'],
                },
            ],
        },

        /* ---------------- Reports ---------------- */
        {
            title: 'Reports',
            icon: MessageSquareWarning,
            items: [
                {
                    title: 'Incidents',
                    href: '/incidents',
                    allowedFeatures: ['incidents'],
                    allowedPermissions: ['view'],
                },
            ],
        },

        /* ---------------- Set Up ---------------- */
        {
            title: 'Set Up',
            icon: Settings2,
            items: [
                {
                    title: 'Positions',
                    href: '/positions',
                    allowedFeatures: ['positions'],
                    allowedPermissions: ['view'],
                },
                {
                    title: 'Shifts',
                    href: '/shifts',
                    allowedFeatures: ['shifts'],
                    allowedPermissions: ['view'],
                },
                {
                    title: 'Approval Chains',
                    href: '/approvalchains',
                    allowedFeatures: ['approval_chains'],
                    allowedPermissions: ['view'],
                },
                {
                    title: 'Salary Grades',
                    href: '/salarygrades',
                    allowedFeatures: ['salary_grades'],
                    allowedPermissions: ['view'],
                },
                {
                    title: 'Organizational Chart',
                    href: '/organizational-chart',
                    allowedFeatures: ['organizational_chart'],
                    allowedPermissions: ['view'],
                },
            ],
        },

        /* ---------------- Admin ---------------- */
        {
            title: 'Admin',
            icon: ShieldBan,
            items: [
                {
                    title: 'Roles',
                    href: '/roles',
                    allowedFeatures: ['roles'],
                    allowedPermissions: ['view'],
                },
                {
                    title: 'Users',
                    href: '/users',
                    allowedFeatures: ['users'],
                    allowedPermissions: ['view'],
                },
            ],
        },
    ],
};

/* ---------------- RBAC Filter ---------------- */
const filteredNav = computed(() => {
    return sidebarData.navMain
        .map((group) => {
            const allowedItems = group.items.filter((item) => {
                // RBAC check
                const hasPermission = permissionStore.viewWrapper(
                    [],
                    item.allowedFeatures || [],
                    item.allowedPermissions || [],
                );

                // Employee check
                const employeeCheck =
                    !item.requireEmployee || hasEmployeeInActiveOrg.value;

                return hasPermission && employeeCheck;
            });

            if (!allowedItems.length) return null;

            return {
                ...group,
                items: allowedItems,
            };
        })
        .filter(Boolean);
});

const canViewOrganizationSwitcher = computed(() => {
    return permissionStore.viewWrapper(
        [], // allowedRoles
        ['company_switcher'], // allowedFeatures
        ['view'], // allowedPermissions
    );
});
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link href="/myinfo">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="filteredNav" />
        </SidebarContent>

        <SidebarFooter v-if="canViewOrganizationSwitcher">
            <OrganizationSwitcher :organizations="page.props.organizations" />
        </SidebarFooter>

        <SidebarRail />
    </Sidebar>
</template>
