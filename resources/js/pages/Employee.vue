<script setup lang="ts">
import BaseSearch from '@/components/BaseSearch.vue';
import EmptyState from '@/components/EmptyState.vue';
import LoadingSkeleton from '@/components/LoadingSkeleton.vue';
import { Button } from '@/components/ui/button';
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
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from '@/components/ui/tooltip';
import {
    Briefcase,
    ChevronsUpDown,
    IdCard,
    Network,
    SearchX,
    Timer,
    User,
} from 'lucide-vue-next';

import BaseTitleBar from '@/components/BaseTitleBar.vue';
import { EMPLOYEE_HEADERS } from '@/constants/tableConfig';
import AppLayout from '@/layouts/AppLayout.vue';
import { employee_archive, employees } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Employee, Position, Shift } from '@/types/employeeInterfaces';
import { Head, router } from '@inertiajs/vue3';
import { BadgePlus, ChartNetwork, Users2 } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';
import { toast } from 'vue-sonner';
import EmployeeTableRow from './employees/EmployeeTableRow.vue';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Employees', href: employees().url },
];
const getSubTitle = ref('Manage and View Employee List');

const activeTab = ref('employees'); // default tab

const tabs = [
    { value: 'employees', label: 'Employees', icon: Users2 },

    {
        value: 'organizationchart',
        label: 'Organization Chart',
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
    positions: Position[];
    shifts: Shift[];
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
            positions: employee.positions ?? [],
            position_name: employee.positions?.[0]?.name,
            shift_name: employee.shift?.name ?? 'N/A',
            shift_uuid: employee.shift?.uuid ?? null,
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
            employees().url,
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

const showChartDialog = ref(false);
const Loading = ref(false);

const handleAddClick = () => {
    Loading.value = true;
    if (activeTab.value === 'employees') {
        router.visit(`/people/employees/create-employee`, {
            data: { tab: activeTab.value },
            preserveState: true,
            onFinish: () => {
                Loading.value = false;
            },
        });
    } else if (activeTab.value === 'organizationchart') {
        showChartDialog.value = true;
    }
};

const selectedEmployee = ref<Employee | null>(null);

const handleViewEmployee = (employee: Employee) => {
    selectedEmployee.value = employee;
    console.log(employee);
    router.visit(`/people/employees/${employee.uuid}`, {
        data: { tab: activeTab.value },
        preserveState: true,
    });
};

const handleArchiveEmployee = (uuid: string) => {
    router.delete(employee_archive({ employee: uuid }).url, {
        preserveScroll: true,
        onSuccess: () => {
            toast.success('Employee Archived', {
                description:
                    'The record was moved to archives and slots were released.',
            });
        },
        onError: () => {
            toast.error('Archive Failed', {
                description:
                    'Something went wrong while archiving. Please try again.',
            });
        },
    });
};

const sortColumn = ref<string | null>(null);
const sortDirection = ref<'asc' | 'desc'>('asc');

const handleSort = (column: string) => {
    if (sortColumn.value === column) {
        // Toggle direction
        sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortColumn.value = column;
        sortDirection.value = 'asc';
    }
};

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
    <Head title="Employees" />
    <AppLayout :breadcrumbs="breadcrumbs">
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
                        <div
                            v-if="activeTab === 'employees'"
                            class="mt-4 flex justify-between"
                        >
                            <BaseSearch
                                v-model="searchQuery"
                                :placeholder="`Search ${activeTab}...`"
                            />
                            <Button
                                variant="bridge_digital"
                                @click="handleAddClick"
                                class="flex items-center gap-2"
                                :disabled="Loading"
                            >
                                <motion.div
                                    :animate="
                                        Loading
                                            ? { rotate: 360 }
                                            : { rotate: 0 }
                                    "
                                    :transition="
                                        Loading
                                            ? {
                                                  repeat: Infinity,
                                                  duration: 0.8,
                                                  ease: 'linear',
                                              }
                                            : { duration: 0.2 }
                                    "
                                    class="flex items-center"
                                >
                                    <BadgePlus class="h-4 w-4" />
                                </motion.div>

                                Create Employee
                            </Button>
                        </div>

                        <TabsContent value="employees" class="mt-4">
                            <div>
                                <Table
                                    class="min-w-full overflow-hidden rounded-lg border border-gray-300"
                                >
                                    <TableHeader>
                                        <TableRow>
                                            <TableHead
                                                v-for="header in EMPLOYEE_HEADERS"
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

                                        <EmptyState
                                            v-else-if="!sortedEmployees.length"
                                            :search-query="searchQuery"
                                            :colspan="7"
                                            @clear-search="searchQuery = ''"
                                        />

                                        <!-- Actual Data -->
                                        <template v-else>
                                            <EmployeeTableRow
                                                v-for="employee in sortedEmployees"
                                                :key="employee.id"
                                                :employee="employee"
                                                @view="handleViewEmployee"
                                                @archive="handleArchiveEmployee"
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
    </AppLayout>
</template>
