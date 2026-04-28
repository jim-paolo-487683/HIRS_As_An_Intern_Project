<script setup lang="ts">
import { Avatar, AvatarFallback } from '@/components/ui/avatar';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuShortcut,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { toast } from 'vue-sonner';

import {
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    useSidebar,
} from '@/components/ui/sidebar';

import { usePage } from '@inertiajs/vue3'; // 1. Import usePage
import { ChevronsUpDown, Plus } from 'lucide-vue-next';
import Badge from './ui/badge/Badge.vue';
import Spinner from './ui/spinner/Spinner.vue';
type Organization = {
    id: number;
    uuid: string;
    name: string;
    code: string;
    status: string;
};

interface Feature  {
  id: number;
  tag: string;
  name: string;
  permissions: string[];
}

interface User {
  uuid: string;
  employee_id: string;
  name: string;
  email: string;
  email_verified_at: string | null;
  two_factor_confirmed_at: string | null;
  user_signature: string | null;
  created_at: string;
  updated_at: string;
  deleted_at: string | null;
  user_features: Feature [];
}

// Props from Inertia page
const props = defineProps<{
    user: User;
    organizations: Organization[];
    activeOrganizationUuid: string;
}>();


// Computed array of user features
const userFeatures = computed<Feature[]>(() => props.user.user_features ?? [])

const can = (featureTag: string, permission: string) => {
  return userFeatures.value.some(
    (f) => f.tag === featureTag && f.permissions.includes(permission)
  )
}

const { isMobile } = useSidebar();
const isLoading = ref(false);

const page = usePage(); // 2. Access the global Inertia page object

console.log(`Logging page object`, page.props);
// use a computed property that stays synced with the server session.
const activeOrgUuid = computed(() => page.props.auth.active_organization_id);

const activeOrganization = computed(
    () =>
        props.organizations.find((c) => c.uuid === activeOrgUuid.value) ??
        props.organizations[0],
);

// Handle company selection
const selectOrganization = (organization: Organization) => {
    // Prevent double-clicking or switching to the same org
    if (isLoading.value || organization.uuid === activeOrgUuid.value) return;

    isLoading.value = true;

    // 1. Start the loading state in the UI
    const toastId = toast.loading('Switching Organization...', {
        description: `Preparing workspace for ${organization.name}.`,
    });

    router.post(
        `/organization/switch/${organization.uuid}`, 
        {}, 
        {
            preserveScroll: true,
            onSuccess: () => {
                // 2. Transform loading to success
                toast.success('Organization Switched', {
                    id: toastId, // Replaces the loading toast
                    description: `Now viewing ${organization.name}`,
                });
                console.log('Switched to:', organization.name);
            },
            onError: (errors) => {
                // 3. Transform loading to error
                toast.error('Switch Failed', {
                    id: toastId,
                    description: 'Could not switch organization. Please try again.',
                });
                console.error(errors);
            },
            onFinish: () => {
                isLoading.value = false;
            },
        },
    );
};
</script>

<template>
    <SidebarMenu>
        <SidebarMenuItem>
            <DropdownMenu>
                <DropdownMenuTrigger as-child>
                    <SidebarMenuButton
                        size="lg"
                        class="data-[state=open]:bg-sidebar-accent data-[state=open]:text-sidebar-accent-foreground"
                        :disabled="isLoading"
                    >
                        <!-- Loading Indicator -->
                        <div
                            v-if="isLoading"
                            class="flex aspect-square size-8 items-center justify-center rounded-lg bg-sidebar-primary text-sidebar-primary-foreground"
                        >
                            <Spinner
                                class="rounded-lg text-black dark:text-white"
                            />
                        </div>

                        <!-- Company Icon -->
                        <Avatar v-else class="h-8 w-8 rounded-lg">
                            <AvatarFallback
                                class="rounded-lg text-black dark:text-white"
                            >
                                {{ activeOrganization.code[0] }}
                            </AvatarFallback>
                        </Avatar>

                        <!-- Company Info -->
                        <div
                            class="grid flex-1 text-left text-sm leading-tight"
                        >
                            <span class="truncate font-medium">{{
                                activeOrganization.name
                            }}</span>
                            <Badge variant="secondary">{{
                                activeOrganization.code
                            }}</Badge>
                        </div>

                        <ChevronsUpDown class="ml-auto" />
                    </SidebarMenuButton>
                </DropdownMenuTrigger>

                <DropdownMenuContent
                    class="w-[--reka-dropdown-menu-trigger-width] min-w-56 rounded-lg"
                    align="start"
                    :side="isMobile ? 'bottom' : 'right'"
                    :side-offset="4"
                >
                    <DropdownMenuLabel class="text-xs text-muted-foreground">
                        Organizations
                    </DropdownMenuLabel>

                    <DropdownMenuItem
                        v-for="(organization, index) in organizations"
                        :key="organization.uuid"
                        class="gap-2 p-2"
                        :class="{
                            'bg-accent': organization.uuid === activeOrgUuid,
                            'cursor-not-allowed opacity-50':
                                organization.uuid === activeOrgUuid,
                        }"
                        :disabled="
                            isLoading || organization.uuid === activeOrgUuid
                        "
                        @click="selectOrganization(organization)"
                    >
                        {{ organization.name }}
                        <DropdownMenuShortcut v-if="index < 9"
                            >⌘{{ index + 1 }}</DropdownMenuShortcut
                        >
                    </DropdownMenuItem>

                    <DropdownMenuSeparator />

                    <!-- Add organization Placeholder -->
                    <DropdownMenuItem class="gap-2 p-2">
                        <div
                            class="flex size-6 items-center justify-center rounded-md border bg-transparent"
                        >
                            <Plus class="size-4" />
                        </div>
                        <div class="font-medium text-muted-foreground">
                            Add Organization
                        </div>
                    </DropdownMenuItem>
                </DropdownMenuContent>
            </DropdownMenu>
        </SidebarMenuItem>
    </SidebarMenu>
</template>
