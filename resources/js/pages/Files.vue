<script setup lang="ts">
import BaseSearch from '@/components/BaseSearch.vue';
import BaseTitleBar from '@/components/BaseTitleBar.vue';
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
import AppLayout from '@/layouts/AppLayout.vue';
import { files } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import {
    Asset,
    AssetsByPosition,
    DocumentsByCategory,
    Employee,
    Position,
    SalaryGrade,
    Shift,
    StatutoryInfo,
    Unit,
} from '@/types/employeeInterfaces';
import { Head, router } from '@inertiajs/vue3';
import { IdCard, SearchX } from 'lucide-vue-next';
import { motion } from 'motion-v';
import { computed, ref, watch } from 'vue';
import ViewFiles from './files/ViewFiles.vue';

const breadcrumbs: BreadcrumbItem[] = [
    { title: '201 Files', href: files().url },
];
const getSubTitle = ref('Manage and View Employee Records');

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
    units: Unit[];
    assets: Asset[];
    shifts: Shift;
    salarygrades: SalaryGrade[];
    documents: DocumentsByCategory;
    statutory_info: StatutoryInfo;
    assetsByPosition: AssetsByPosition;
    filters?: {
        search?: string;
    };
}>();

console.log(props.employees);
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
    if (searchTimeout) clearTimeout(searchTimeout);
    isLoading.value = true;
    searchTimeout = setTimeout(() => {
        router.get(
            files().url,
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
    }, 500);
});

const selectedEmployee = ref<Employee | null>(null);
const isDrawerOpen = ref(false);

const handleViewEmployee = (employee: Employee) => {
    
    selectedEmployee.value = employee;
    console.log('selectedEmployee',selectedEmployee)
    isDrawerOpen.value = true;
};

const sortColumn = ref<string | null>(null);
const sortDirection = ref<'asc' | 'desc'>('asc');

// Kept logic for future sort dropdown implementation if needed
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
    <Head title="201 Files" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <motion.div
            :initial="{ opacity: 0, x: -20 }"
            :animate="{ opacity: 1, x: 0 }"
            :transition="{ duration: 0.5, ease: 'easeOut' }"
        >
            <div class="px-8 py-6">
                <BaseTitleBar
                    :title="breadcrumbs[0].title"
                    :subtitle="getSubTitle"
                />

                <div class="mt-6 flex flex-col gap-6">
                    <div
                        class="flex flex-col justify-between gap-4 sm:flex-row"
                    >
                        <BaseSearch
                            v-model="searchQuery"
                            placeholder="Search by name or ID..."
                            class="w-full sm:w-96"
                        />
                    </div>

                    <div
                        v-if="isLoading"
                        class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
                    >
                        <div
                            v-for="i in 8"
                            :key="`skel-${i}`"
                            class="space-y-4 rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
                        >
                            <div class="flex items-center gap-4">
                                <Skeleton class="h-12 w-12 rounded-full" />
                                <div class="space-y-2">
                                    <Skeleton class="h-4 w-32" />
                                    <Skeleton class="h-3 w-24" />
                                </div>
                            </div>
                            <div class="space-y-2 pt-2">
                                <Skeleton class="h-4 w-full" />
                                <Skeleton class="h-4 w-2/3" />
                            </div>
                            <Skeleton class="mt-4 h-10 w-full rounded-md" />
                        </div>
                    </div>

                    <div
                        v-else-if="!sortedEmployees.length"
                        class="flex flex-col items-center justify-center rounded-lg border border-dashed py-20"
                    >
                        <SearchX class="mb-3 h-12 w-12 text-gray-400" />
                        <h3 class="text-lg font-medium text-gray-900">
                            No records found
                        </h3>
                        <p class="mb-4 text-sm text-gray-500">
                            {{
                                searchQuery
                                    ? `No results for "${searchQuery}"`
                                    : 'No employees available'
                            }}
                        </p>
                        <Button
                            v-if="searchQuery"
                            variant="outline"
                            size="sm"
                            @click="searchQuery = ''"
                        >
                            Clear search
                        </Button>
                    </div>

                    <div
                        v-else
                        class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
                    >
                        <motion.div
                            v-for="(employee, index) in sortedEmployees"
                            :key="employee.id"
                            :initial="{ opacity: 0, y: 20 }"
                            :animate="{ opacity: 1, y: 0 }"
                            :transition="{ duration: 0.4, delay: index * 0.05 }"
                            @click="handleViewEmployee(employee.raw)"
                            class="group relative cursor-pointer pt-4"
                        >
                            <div
                                class="absolute top-0 left-0 h-6 w-24 rounded-t-lg bg-gray-200 transition-colors group-hover:bg-primary/20"
                            />

                            <div
                                class="relative flex flex-col rounded-xl rounded-tl-none border-2 border-gray-200 bg-white shadow-sm transition-all group-hover:-translate-y-1 group-hover:border-primary group-hover:shadow-md"
                            >
                                <div
                                    class="flex flex-col items-center p-6 text-center"
                                >
                                    <div
                                        class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-lg font-bold text-gray-600 ring-4 ring-white transition-colors group-hover:bg-primary/10 group-hover:text-primary"
                                    >
                                        {{
                                            (employee.first_name[0] || '') +
                                            (employee.last_name[0] || '')
                                        }}
                                    </div>

                                    <h3
                                        class="line-clamp-1 font-bold text-gray-900 transition-colors group-hover:text-primary"
                                    >
                                        {{ employee.first_name }}
                                        {{ employee.last_name }}
                                    </h3>

                                    <div
                                        class="mt-1 flex items-center gap-1.5 rounded-full border border-gray-100 bg-gray-50 px-2.5 py-0.5 text-[11px] font-medium text-gray-500"
                                    >
                                        <IdCard class="h-3 w-3" />
                                        {{ employee.employee_id }}
                                    </div>
                                </div>
                            </div>
                        </motion.div>
                    </div>
                    <div
                        class="mt-4 border-t pt-4"
                        v-if="props.employees.total > 0"
                    >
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
                                        props.employees.current_page === 1 ||
                                        isLoading
                                    "
                                    @click="
                                        props.employees.prev_page_url &&
                                        !isLoading &&
                                        handlePagination(
                                            props.employees.prev_page_url,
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
                                            props.employees.next_page_url,
                                        )
                                    "
                                />
                            </PaginationContent>
                        </Pagination>
                    </div>
                </div>
            </div>
        </motion.div>

        <!-- ViewFiles Drawer -->
        <ViewFiles
            v-model:open="isDrawerOpen"
            :employee="selectedEmployee"
            :positions="props.positions"
            :units="props.units"
            :assets="props.assets"
            :shifts="props.shifts"
            :salarygrades="props.salarygrades"
            :documents="props.documents"
            :statutory_info="props.statutory_info"
            :assetsByPosition="props.assetsByPosition"
        />
    </AppLayout>
</template>
