<script setup lang="ts">
import BaseSearch from '@/components/BaseSearch.vue';
import BaseTitleBar from '@/components/BaseTitleBar.vue';
import DotDropDownMenuActions from '@/components/DotDropDownMenuActions.vue';
import { Button } from '@/components/ui/button';
import {
    Pagination,
    PaginationContent,
    PaginationEllipsis,
    PaginationItem,
    PaginationNext,
    PaginationPrevious,
} from '@/components/ui/pagination';
import { Skeleton } from '@/components/ui/skeleton';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { Head, router } from '@inertiajs/vue3';
import { computed, onUnmounted, ref, watch } from 'vue';

import Badge from '@/components/ui/badge/Badge.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { roles } from '@/routes';
import type { BreadcrumbItem } from '@/types';
import { AlignLeft, BadgePlus, SearchX, ShieldCheck } from 'lucide-vue-next';
import { motion } from 'motion-v';
import { toast } from 'vue-sonner';
import ManageRolePermissionsDialog from './roles/ManageRolePermissionsDialog.vue';

interface Role {
    id: number;
    uuid: string;
    code: string;
    name: string;
    description: string;
    permissions: Array<{
        uuid: string;
        code: string;
        name: string;
    }>;
}

interface RolesPaginationData {
    data: Role[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

interface Permission {
    uuid: string;
    code: string;
    name: string;
}

interface Module {
    uuid: string;
    code: string;
    name: string;
    description: string;
}

const props = defineProps<{
    roles: RolesPaginationData;
    permissions: Permission[];
    modules: Module[];
    filters?: {
        search?: string;
    };
}>();

/* -------------------------------------------------------------------------- */
/* Page Meta                                                                   */
/* -------------------------------------------------------------------------- */

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Roles', href: roles().url }];
const subtitle = 'Define system roles and configure permissions';

/* -------------------------------------------------------------------------- */
/* Search                                                                      */
/* -------------------------------------------------------------------------- */

// Initialize search from backend filters
const searchQuery = ref(props.filters?.search || '');

// Loading state
const isLoading = ref(false);

// Debounce timer
let searchTimeout: number | null = null;

// Watch for search changes and debounce
watch(searchQuery, (newValue) => {
    // Clear existing timeout
    if (searchTimeout) {
        clearTimeout(searchTimeout);
    }

    // Set loading state immediately for better UX
    isLoading.value = true;

    // Set new timeout
    searchTimeout = setTimeout(() => {
        router.get(
            roles().url,
            { search: newValue },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onFinish: () => {
                    isLoading.value = false;
                },
            },
        );
    }, 500); // 500ms debounce
});

// Cleanup on unmount
onUnmounted(() => {
    if (searchTimeout) {
        clearTimeout(searchTimeout);
    }
});

/* -------------------------------------------------------------------------- */
/* Actions                                                                     */
/* -------------------------------------------------------------------------- */
const selectedRoleExisting = computed(() => {
    if (!selectedRole.value) return {};
    const perms: Record<string, string[]> = {};
    selectedRole.value.permissions.forEach((p) => {
        const moduleUuid = p.pivot.module_id; // make sure your pivot exists
        if (!perms[moduleUuid]) perms[moduleUuid] = [];
        perms[moduleUuid].push(p.code);
    });
    return perms;
});

const showPermissionDialog = ref(false);
const selectedRole = ref<Role | null>(null);

const handleCreateRole = () => {
    router.visit('/setup/roles/create');
};

const handleDeleteRole = (uuid: string) => {
    router.delete(`/setup/roles/${uuid}`, {
        onSuccess: () => toast.success('Role deleted'),
        onError: () => toast.error('Failed to delete role'),
    });
};

const handleConfigurePermissions = (role: Role) => {
    selectedRole.value = role;
    showPermissionDialog.value = true;
};

// Handle pagination navigation
const handlePagination = (url: string) => {
    if (isLoading.value) return;

    isLoading.value = true;

    router.get(
        url,
        {},
        {
            preserveState: true,
            preserveScroll: true,
            onFinish: () => {
                isLoading.value = false;
            },
        },
    );
};
</script>

<template>
    <Head title="Roles" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <motion.div
            :initial="{ opacity: 0, x: -70 }"
            :animate="{ opacity: 4, x: 0 }"
            :transition="{ duration: 0.7, ease: 'easeOut' }"
        >
            <div class="px-12">
                <BaseTitleBar title="Roles" :subtitle="subtitle" />

                <div class="mt-4 flex items-center justify-between px-6">
                    <BaseSearch
                        v-model="searchQuery"
                        placeholder="Search roles..."
                        class="flex-1"
                        :disabled="isLoading"
                    />
                    <Button variant="bridge_digital" @click="handleCreateRole">
                        <BadgePlus class="mr-2 h-4 w-4" />
                        Create Role
                    </Button>
                </div>

                <!-- Empty State -->
                <div
                    v-if="!isLoading && props.roles.data.length === 0"
                    class="mx-6 mt-6 flex flex-col items-center justify-center rounded-lg border border-dashed p-12 text-center"
                >
                    <SearchX class="mb-4 h-12 w-12 text-muted-foreground" />
                    <h3 class="mb-2 text-lg font-semibold">No roles found</h3>
                    <p class="mb-4 text-sm text-muted-foreground">
                        {{
                            searchQuery
                                ? `No results for "${searchQuery}". Try a different search term.`
                                : 'Get started by creating your first role.'
                        }}
                    </p>
                    <Button
                        v-if="!searchQuery"
                        variant="bridge_digital"
                        @click="handleCreateRole"
                    >
                        <BadgePlus class="mr-2 h-4 w-4" />
                        Create Role
                    </Button>
                </div>

                <div
                    v-if="props.roles.data.length > 0"
                    class="mt-6 flex flex-col gap-6 px-6"
                >
                    <Table class="rounded-lg border">
                        <TableHeader>
                            <TableRow>
                                <TableHead>
                                    <div class="flex items-center gap-2">
                                        <ShieldCheck class="h-4 w-4" />
                                        Role
                                    </div>
                                </TableHead>
                                <TableHead>
                                    <div class="flex items-center gap-2">
                                        <AlignLeft class="h-4 w-4" />
                                        Description
                                    </div>
                                </TableHead>
                                <TableHead>Actions</TableHead>
                            </TableRow>
                        </TableHeader>

                        <TableBody>
                            <template v-if="isLoading">
                                <!-- Loading skeletons -->
                                <TableRow v-for="i in 5" :key="i">
                                    <TableCell>
                                        <Skeleton class="h-6 w-[120px]" />
                                    </TableCell>
                                    <TableCell>
                                        <Skeleton class="h-4 w-[300px]" />
                                    </TableCell>
                                    <TableCell>
                                        <Skeleton class="h-8 w-8 rounded-full" />
                                    </TableCell>
                                </TableRow>
                            </template>
                            <template v-else>
                                <TableRow
                                    v-for="role in props.roles.data"
                                    :key="role.uuid"
                                >
                                    <TableCell class="font-medium">
                                        <Badge variant="secondary">
                                            {{ role.name }}
                                        </Badge>
                                    </TableCell>

                                    <TableCell class="font-medium">
                                        {{ role.description }}
                                    </TableCell>

                                    <TableCell>
                                        <DotDropDownMenuActions
                                            :item="role"
                                            :showView="true"
                                            viewLabel="Permissions"
                                            @view="handleConfigurePermissions(role)"
                                            @delete="handleDeleteRole(role.uuid)"
                                        />
                                    </TableCell>
                                </TableRow>
                            </template>
                        </TableBody>
                    </Table>

                    <!-- Pagination -->
                    <Pagination
                        v-if="props.roles.last_page > 1"
                        v-slot="{ page }"
                        :items-per-page="props.roles.per_page"
                        :total="props.roles.total"
                        :default-page="props.roles.current_page"
                        class="mt-6"
                    >
                        <PaginationContent v-slot="{ items }">
                            <!-- Previous -->
                            <PaginationPrevious
                                :disabled="props.roles.current_page === 1 || isLoading"
                                @click="
                                    props.roles.prev_page_url &&
                                    !isLoading &&
                                    handlePagination(props.roles.prev_page_url)
                                "
                            />

                            <!-- Page Numbers -->
                            <template
                                v-for="item in items"
                                :key="item.type === 'page' ? item.value : 'ellipsis'"
                            >
                                <PaginationItem
                                    v-if="item.type === 'page'"
                                    :value="item.value"
                                    :is-active="item.value === props.roles.current_page"
                                    @click="
                                        !isLoading &&
                                        handlePagination(
                                            `?page=${item.value}${searchQuery ? `&search=${searchQuery}` : ''}`,
                                        )
                                    "
                                >
                                    {{ item.value }}
                                </PaginationItem>
                                <PaginationEllipsis v-else />
                            </template>

                            <!-- Next -->
                            <PaginationNext
                                :disabled="
                                    props.roles.current_page === props.roles.last_page ||
                                    isLoading
                                "
                                @click="
                                    props.roles.next_page_url &&
                                    !isLoading &&
                                    handlePagination(props.roles.next_page_url)
                                "
                            />
                        </PaginationContent>
                    </Pagination>
                </div>

                <!-- <ManageRolePermissionsDialog
                v-model:open="showPermissionDialog"
                :role="selectedRole"
                :modules="props.modules"
                :permissions="props.permissions"
            /> -->
            </div>
        </motion.div>
    </AppLayout>
</template>