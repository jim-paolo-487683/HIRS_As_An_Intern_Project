<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { computed, onUnmounted, ref, watch } from 'vue';

import BaseSearch from '@/components/BaseSearch.vue';
import BaseTitleBar from '@/components/BaseTitleBar.vue';
import DotDropDownMenuActions from '@/components/DotDropDownMenuActions.vue';
import { Badge } from '@/components/ui/badge';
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
import AppLayout from '@/layouts/AppLayout.vue';
import ManageUserAccessDialog from './users/ManageUserAccessDialog.vue';

import { user_delete, users } from '@/routes';
import type { BreadcrumbItem } from '@/types';
import {
    BadgePlus,
    ChevronsUpDown,
    SearchX,
    ShieldCheck,
    User as UserIcon,
} from 'lucide-vue-next';
import { motion } from 'motion-v';
import { toast } from 'vue-sonner';

import CreateUserDialog from './users/CreateUserDialog.vue';

interface User {
    id: number;
    uuid: string;
    employee_id: string | null;
    name: string;
    email: string;
    employee: {
        id: number;
        uuid: string;
        display_employee_id: string;
        first_name: string;
        last_name: string;
        status: string;
    };
    roles: Array<{
        uuid: string;
        code: string;
        name: string;
        description: string;
    }>;
    modules: Array<{
        uuid: string;
        code: string;
        name: string;
        description: string;
    }>;
}
interface Employee {
    id: number;
    uuid: string;
    first_name: string;
    last_name: string;
}

interface Role {
    id: number;
    uuid: string;
    code: string;
    name: string;
    description: string;
}

// interface Unit {
//     id: number;
//     uuid: string;
//     name: string;
//     parent_id: string;
// }

interface Unit {
    id: number;
    uuid: string;
    name: string;
    type: string;
    organization: {
        uuid: string;
        name: string;
    };
}

interface Module {
    uuid: string;
    code: string;
    name: string;
    description: string;
}

interface UserPaginationData {
    data: User[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

/* -------------------------------------------------------------------------- */
/* Props                                                                       */
/* -------------------------------------------------------------------------- */
const props = defineProps<{
    users: UserPaginationData;
    modules: Module[];
    employees: Employee[];
    roles: Role[];
    units: Unit[];
    filters?: {
        search?: string;
    };
}>();

/* -------------------------------------------------------------------------- */
/* Page Meta                                                                   */
/* -------------------------------------------------------------------------- */
const breadcrumbs: BreadcrumbItem[] = [{ title: 'Users', href: users().url }];
const subtitle = 'Manage and view system users';

/* -------------------------------------------------------------------------- */
/* Search + Sort                                                               */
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
            users().url,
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

const sortColumn = ref<'name' | 'position' | 'roles' | null>(null);
const sortDirection = ref<'asc' | 'desc'>('asc');

const handleSort = (column: 'name' | 'position' | 'roles') => {
    if (sortColumn.value === column) {
        sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortColumn.value = column;
        sortDirection.value = 'asc';
    }
};

const sortedUsers = computed(() => {
    const usersList = props.users.data;
    if (!sortColumn.value) return usersList;
    
    return [...usersList].sort((a, b) => {
        let valA: string;
        let valB: string;

        if (sortColumn.value === 'roles') {
            valA = a.roles.map((r) => r.name).join(', ');
            valB = b.roles.map((r) => r.name).join(', ');
        } else {
            valA = a[sortColumn.value].toLowerCase();
            valB = b[sortColumn.value].toLowerCase();
        }

        if (valA < valB) return sortDirection.value === 'asc' ? -1 : 1;
        if (valA > valB) return sortDirection.value === 'asc' ? 1 : -1;
        return 0;
    });
});

/* -------------------------------------------------------------------------- */
/* Actions                                                                     */
/* -------------------------------------------------------------------------- */
const showCreateUserDialog = ref(false);
const handleCreateUser = () => {
    showCreateUserDialog.value = true;
};

const handleDeleteUser = (uuid: string) => {
    router.delete(user_delete({ user: uuid }).url, {
        onSuccess: () => toast.success('User deleted successfully'),
        onError: () => toast.error('Failed to delete user'),
    });
};

const showEditUserDialog = ref(false);
const handleEditUser = (uuid: string) => {

}

const showRolePermissionDialog = ref(false);
const selectedUser = ref<User | null>(null);

const handleViewUser = (user: User) => {
    selectedUser.value = user;
    showRolePermissionDialog.value = true;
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
    <Head title="Users" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="px-12">
            <BaseTitleBar title="Users" :subtitle="subtitle" />

                <!-- Search + Button aligned with table padding -->
                <div class="mt-4 flex items-center justify-between px-6">
                    <BaseSearch
                        v-model="searchQuery"
                        placeholder="Search users..."
                        class="flex-1"
                        :disabled="isLoading"
                    />
                    <Button variant="bridge_digital" @click="handleCreateUser">
                        <BadgePlus class="mr-2 h-4 w-4" />
                        Create User
                    </Button>
                </div>

                <!-- Empty State -->
                <div
                    v-if="!isLoading && sortedUsers.length === 0"
                    class="mx-6 mt-6 flex flex-col items-center justify-center rounded-lg border border-dashed p-12 text-center"
                >
                    <SearchX class="mb-4 h-12 w-12 text-muted-foreground" />
                    <h3 class="mb-2 text-lg font-semibold">No users found</h3>
                    <p class="mb-4 text-sm text-muted-foreground">
                        {{
                            searchQuery
                                ? `No results for "${searchQuery}". Try a different search term.`
                                : 'Get started by creating your first user.'
                        }}
                    </p>
                    <Button
                        v-if="!searchQuery"
                        variant="bridge_digital"
                        @click="handleCreateUser"
                    >
                        <BadgePlus class="mr-2 h-4 w-4" />
                        Create User
                    </Button>
                </div>

                <div v-if="sortedUsers.length > 0" class="mt-6 flex flex-col gap-6 px-6">
                    <Table class="rounded-lg border">
                        <TableHeader>
                            <TableRow>
                                <TableHead
                                    class="cursor-pointer pl-8"
                                    @click="handleSort('name')"
                                >
                                    <div class="flex items-center gap-2">
                                        <UserIcon class="h-4 w-4" />
                                        Name
                                        <ChevronsUpDown
                                            class="h-4 w-4 text-muted-foreground"
                                        />
                                    </div>
                                </TableHead>

                                <TableHead>
                                    <div class="flex items-center gap-2">
                                        <ShieldCheck class="h-4 w-4" />
                                        Role(s)
                                    </div>
                                </TableHead>

                                <TableHead> Actions </TableHead>
                            </TableRow>
                        </TableHeader>

                        <TableBody>
                            <template v-if="isLoading">
                                <!-- Loading skeletons -->
                                <TableRow v-for="i in 5" :key="i">
                                    <TableCell>
                                        <div class="flex flex-col gap-2">
                                            <Skeleton class="h-4 w-[200px]" />
                                            <Skeleton class="h-3 w-[150px]" />
                                        </div>
                                    </TableCell>
                                    <TableCell>
                                        <div class="flex flex-col gap-1.5">
                                            <Skeleton class="h-6 w-[100px]" />
                                            <Skeleton class="h-6 w-[120px]" />
                                        </div>
                                    </TableCell>
                                    <TableCell>
                                        <Skeleton class="h-8 w-8 rounded-full" />
                                    </TableCell>
                                </TableRow>
                            </template>
                                <TableRow v-for="user in sortedUsers" :key="user.id">
                                    <!-- Name & Email -->
                                    <TableCell>
                                        <div class="flex items-center gap-4">
                                            <div class="flex min-w-0 flex-col">
                                                <div
                                                    class="truncate font-medium text-gray-900"
                                                >
                                                    {{ user.name }}
                                                </div>
                                                <div class="truncate text-xs text-gray-500">
                                                    {{ user.email }}
                                                </div>
                                            </div>
                                        </div>
                                    </TableCell>

                                    <!-- Roles with description -->
                                    <TableCell class="align-top">
                                        <div
                                            class="flex max-h-32 w-[240px] flex-col gap-1.5 overflow-y-auto py-2"
                                        >
                                            <Badge
                                                v-for="role in user.roles"
                                                :key="role.uuid"
                                                variant="secondary"
                                                class="w-fit text-xs"
                                            >
                                                {{ role.name }}
                                            </Badge>
                                        </div>
                                    </TableCell>

                            <!-- Actions -->
                            <TableCell>
                                <DotDropDownMenuActions
                                    :item="user"
                                    :showView="false"
                                    :showEdit="true"
                                    @edit="handleEditUser(user.uuid)"
                                    @view="handleViewUser(user)"
                                    @delete="handleDeleteUser(user.uuid)"
                                />
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>

                    <!-- Pagination -->
                    <Pagination
                        v-if="props.users.last_page > 1"
                        v-slot="{ page }"
                        :items-per-page="props.users.per_page"
                        :total="props.users.total"
                        :default-page="props.users.current_page"
                        class="mt-6"
                    >
                        <PaginationContent v-slot="{ items }">
                            <!-- Previous -->
                            <PaginationPrevious
                                :disabled="props.users.current_page === 1 || isLoading"
                                @click="
                                    props.users.prev_page_url &&
                                    !isLoading &&
                                    handlePagination(props.users.prev_page_url)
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
                                    :is-active="item.value === props.users.current_page"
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
                                    props.users.current_page === props.users.last_page ||
                                    isLoading
                                "
                                @click="
                                    props.users.next_page_url &&
                                    !isLoading &&
                                    handlePagination(props.users.next_page_url)
                                "
                            />
                        </PaginationContent>
                    </Pagination>

                    <!-- <ManageUserAccessDialog
                    v-model:open="showRolePermissionDialog"
                    :user="selectedUser"
                    :roles="props.roles"
                    :modules="props.modules"
                /> -->

                <CreateUserDialog
                    v-model:open="showCreateUserDialog"
                    :employees="props.employees"
                    :roles="props.roles"
                    :units="props.units"
                />
            </div>
        </div>
    </AppLayout>
</template>