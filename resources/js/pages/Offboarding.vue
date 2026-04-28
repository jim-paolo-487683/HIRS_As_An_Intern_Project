<script setup lang="ts">
import BaseSearch from '@/components/BaseSearch.vue';
import BaseTitleBar from '@/components/BaseTitleBar.vue';
import EmptyState from '@/components/EmptyState.vue';
import LoadingSkeleton from '@/components/LoadingSkeleton.vue';
import {
    Pagination,
    PaginationContent,
    PaginationEllipsis,
    PaginationItem,
    PaginationNext,
    PaginationPrevious,
} from '@/components/ui/pagination';
import {
    Table,
    TableBody,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { OFFBOARDING_HEADERS } from '@/constants/tableConfig';
import AppLayout from '@/layouts/AppLayout.vue';
import { offboarding } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { AssetAssignment, Employee } from '@/types/employeeInterfaces';
import { Head, router } from '@inertiajs/vue3';
import { ChartNetwork, Users2 } from 'lucide-vue-next';
import { motion } from 'motion-v';
import { computed, ref, watch } from 'vue';
import ClearEmployee from './offboarding/ClearEmployee.vue';
import OffboardingTableRow from './offboarding/OffboardingTableRow.vue';
const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Offboarding', href: offboarding().url },
];
const getSubTitle = ref('Manage and View Offboarding Employees');

const activeTab = ref('pending'); // default tab

const tabs = [
    { value: 'pending', label: 'Pending', icon: Users2 },

    {
        value: 'cleared',
        label: 'Cleared',
        icon: ChartNetwork,
    },
];

interface EmployeePaginationData {
    data: Employee[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

const props = defineProps<{
    employees: EmployeePaginationData;
    asset_assignments: AssetAssignment[];
    filters?: {
        search?: string;
    };
}>();

const formattedEmployees = computed(() => {
    return (
        props.employees?.data?.map((employee) => ({
            id: employee.id,
            uuid: employee.uuid,
            employee_id: employee.employee_id,
            first_name: employee.first_name,
            middle_name: employee?.middle_name,
            last_name: employee.last_name,
            email: employee.email,
            asset_assignments: employee.asset_assignments ?? [],
            // position_name: employee.positions?.[0]?.name,
            // shift_name: employee.shift?.name ?? 'N/A',
            status: employee.status,
            raw: employee,
        })) ?? []
    );
});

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
            offboarding().url,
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

const selectedEmployee = ref<Employee | undefined>(undefined);
const isSheetOpen = ref(false);
const handleClearEmployee = (employee: Employee) => {
    selectedEmployee.value = employee;
    isSheetOpen.value = true;
};

const sortColumn = ref<string | null>(null);
const sortDirection = ref<'asc' | 'desc'>('asc');

const sortedEmployees = computed(() => {
    let employees = [...formattedEmployees.value];

    if (!sortColumn.value) return employees;

    return employees.sort((a: any, b: any) => {
        const valA = a[sortColumn.value!] ?? '';
        const valB = b[sortColumn.value!] ?? '';

        if (valA < valB) return sortDirection.value === 'asc' ? -1 : 1;
        if (valA > valB) return sortDirection.value === 'asc' ? 1 : -1;
        return 0;
    });
});

const handlePagination = (url: string) => {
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
    <Head title="Offboarding" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <motion.div
            :initial="{ opacity: 0, x: -70 }"
            :animate="{ opacity: 4, x: 0 }"
            :transition="{ duration: 0.7, ease: 'easeOut' }"
        >
            <div class="px-12">
                <BaseTitleBar
                    :title="breadcrumbs[0].title"
                    :subtitle="getSubTitle"
                />
                <div class="flex flex-col gap-6 px-6">
                    <Tabs v-model="activeTab" class="w-full">
                        <div
                            class="flex flex-col items-center justify-between gap-2.5 overflow-x-auto whitespace-nowrap md:flex-row md:gap-0"
                        >
                            <TabsList class="flex space-x-2 overflow-x-auto">
                                <TabsTrigger
                                    v-for="tab in tabs"
                                    :key="tab.value"
                                    :value="tab.value"
                                >
                                    <div class="flex items-center gap-2">
                                        <component
                                            :is="tab.icon"
                                            class="h-4 w-4"
                                        />
                                        <span>{{ tab.label }}</span>
                                    </div>
                                </TabsTrigger>
                            </TabsList>

                            <!-- Tabs -->
                        </div>

                        <!-- Search Bar -->
                        <div class="mt-4 flex justify-between">
                            <BaseSearch
                                v-model="searchQuery"
                                :placeholder="`Search ${activeTab}...`"
                            />
                        </div>

                        <TabsContent value="pending" class="mt-4">
                            <div>
                                <Table
                                    class="min-w-full overflow-hidden rounded-lg border border-gray-300"
                                >
                                    <TableHeader>
                                        <TableRow>
                                            <TableHead
                                                v-for="header in OFFBOARDING_HEADERS"
                                                :key="header.label"
                                            >
                                                <div
                                                    class="flex items-center gap-1.5"
                                                >
                                                    <component
                                                        v-if="header.icon"
                                                        :is="header.icon"
                                                        class="h-4 w-4 text-gray-400"
                                                    />
                                                    <span>{{
                                                        header.label
                                                    }}</span>
                                                </div>
                                            </TableHead>
                                        </TableRow>
                                    </TableHeader>
                                    <TableBody>
                                        <!-- Loading Skeleton -->
                                        <LoadingSkeleton
                                            v-if="isLoading"
                                            :rows="props.employees.per_page"
                                        />

                                        <!-- Empty State -->
                                        <!-- Empty State -->
                                        <EmptyState
                                            v-else-if="!sortedEmployees.length"
                                            :search-query="searchQuery"
                                            :colspan="7"
                                            @clear-search="searchQuery = ''"
                                        />

                                        <!-- Actual Data -->
                                        <template v-else>
                                            <OffboardingTableRow
                                                v-for="employee in sortedEmployees"
                                                :key="employee.id"
                                                :employee="employee"
                                                @view="
                                                    handleClearEmployee(
                                                        employee.raw,
                                                    )
                                                "
                                            />
                                        </template>
                                    </TableBody>
                                </Table>
                                <Pagination
                                    v-slot="{ page }"
                                    :items-per-page="props.employees.per_page"
                                    :total="props.employees.total"
                                    :default-page="props.employees.current_page"
                                >
                                    <PaginationContent v-slot="{ items }">
                                        <!-- Previous -->
                                        <PaginationPrevious
                                            :disabled="
                                                props.employees.current_page ===
                                                    1 || isLoading
                                            "
                                            @click="
                                                props.employees.prev_page_url &&
                                                !isLoading &&
                                                handlePagination(
                                                    props.employees
                                                        .prev_page_url,
                                                )
                                            "
                                        />

                                        <!-- Page Numbers -->
                                        <template
                                            v-for="item in items"
                                            :key="
                                                item.type === 'page'
                                                    ? item.value
                                                    : 'ellipsis'
                                            "
                                        >
                                            <PaginationItem
                                                v-if="item.type === 'page'"
                                                :value="item.value"
                                                :is-active="
                                                    item.value ===
                                                    props.employees.current_page
                                                "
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
                                                props.employees.current_page ===
                                                    props.employees.last_page ||
                                                isLoading
                                            "
                                            @click="
                                                props.employees.next_page_url &&
                                                !isLoading &&
                                                handlePagination(
                                                    props.employees
                                                        .next_page_url,
                                                )
                                            "
                                        />
                                    </PaginationContent>
                                </Pagination>
                            </div>
                        </TabsContent>

                        <TabsContent value="cleared" class="mt-4">
                            <div>
                                <Table
                                    class="min-w-full overflow-hidden rounded-lg border border-gray-300"
                                >
                                    <TableHeader>
                                        <TableRow>
                                            <TableHead
                                                v-for="header in OFFBOARDING_HEADERS"
                                                :key="header.label"
                                            >
                                                <div
                                                    class="flex items-center gap-1.5"
                                                >
                                                    <component
                                                        v-if="header.icon"
                                                        :is="header.icon"
                                                        class="h-4 w-4 text-gray-400"
                                                    />
                                                    <span>{{
                                                        header.label
                                                    }}</span>
                                                </div>
                                            </TableHead>
                                        </TableRow>
                                    </TableHeader>
                                    <TableBody>
                                        <LoadingSkeleton
                                            v-if="isLoading"
                                            :rows="props.employees.per_page"
                                        />

                                        <EmptyState
                                            v-else-if="!sortedEmployees.length"
                                            :search-query="searchQuery"
                                            :colspan="7"
                                            @clear-search="searchQuery = ''"
                                        />

                                        <!-- Actual Data -->
                                        <template v-else>
                                            <OffboardingTableRow
                                                v-for="employee in sortedEmployees"
                                                :key="employee.id"
                                                :employee="employee"
                                                @view="
                                                    handleClearEmployee(
                                                        employee.raw,
                                                    )
                                                "
                                            />
                                        </template>
                                    </TableBody>
                                </Table>
                                <Pagination
                                    v-slot="{ page }"
                                    :items-per-page="props.employees.per_page"
                                    :total="props.employees.total"
                                    :default-page="props.employees.current_page"
                                >
                                    <PaginationContent v-slot="{ items }">
                                        <!-- Previous -->
                                        <PaginationPrevious
                                            :disabled="
                                                props.employees.current_page ===
                                                    1 || isLoading
                                            "
                                            @click="
                                                props.employees.prev_page_url &&
                                                !isLoading &&
                                                handlePagination(
                                                    props.employees
                                                        .prev_page_url,
                                                )
                                            "
                                        />

                                        <!-- Page Numbers -->
                                        <template
                                            v-for="item in items"
                                            :key="
                                                item.type === 'page'
                                                    ? item.value
                                                    : 'ellipsis'
                                            "
                                        >
                                            <PaginationItem
                                                v-if="item.type === 'page'"
                                                :value="item.value"
                                                :is-active="
                                                    item.value ===
                                                    props.employees.current_page
                                                "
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
                                                props.employees.current_page ===
                                                    props.employees.last_page ||
                                                isLoading
                                            "
                                            @click="
                                                props.employees.next_page_url &&
                                                !isLoading &&
                                                handlePagination(
                                                    props.employees
                                                        .next_page_url,
                                                )
                                            "
                                        />
                                    </PaginationContent>
                                </Pagination>
                            </div>
                        </TabsContent>
                    </Tabs>
                </div>
            </div>
        </motion.div>

        <ClearEmployee
            v-model:open="isSheetOpen"
            :employee="selectedEmployee"
        />
    </AppLayout>
</template>
