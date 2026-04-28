<script setup lang="ts">
import BaseSearch from '@/components/BaseSearch.vue';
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
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from '@/components/ui/tooltip';
import {
    
    ChevronsUpDown,
    IdCard,

    Package,
    SearchX,
    User,
} from 'lucide-vue-next';
import { motion } from 'motion-v';

import BaseTitleBar from '@/components/BaseTitleBar.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { accountability, employee_archive, employees } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { BadgePlus, ChartNetwork, Users2 } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';
import { toast } from 'vue-sonner';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Accountability', href: accountability().url },
];
const getSubTitle = ref('Manage and View Assigned Assets List');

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

interface Employee {
    id: number;
    uuid: string;
    employee_id: string;
    first_name: string;
    middle_name?: string | null;
    last_name: string;
    email: string;
    asset_assignments?: AssetAssignment[];
    status: string;
}
interface AssetAssignment {
    id: number;
    uuid: string;
    asset: Asset;
}

interface Asset {
    uuid: string;
    unit_id: string;
    name: string;
    brand: string;
    serial_no?: string;
    unit: Unit;
}

interface Unit {
    id: number;
    uuid: string;
    name: string;
    type: string;
}



const props = defineProps<{
    employees: EmployeePaginationData;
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
            asset_assignments: employee.asset_assignments || [],
            status: employee.status,
            raw: employee,
        })) ?? []
    );
});

console.log(formattedEmployees);
// Initialize search from backend filters
const searchQuery = ref(props.filters?.search || '');

// Loading state
const isLoading = ref(false);

// Debounce timer
let searchTimeout: NodeJS.Timeout | null = null;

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
            accountability().url,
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
                  
                        <div
                            class="flex flex-col items-center justify-between gap-2.5 overflow-x-auto whitespace-nowrap md:flex-row md:gap-0"
                        >
                            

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
                        
                        </div>

                        
                            <div>
                                <Table
                                    class="min-w-full overflow-hidden rounded-lg border border-gray-300"
                                >
                                    <TableHeader>
                                        <TableRow>
                                            <TableHead>
                                                <div
                                                    class="flex w-[120px] items-center gap-1.5"
                                                >
                                                    <IdCard class="h-4 w-4" />
                                                    Employee Id
                                                </div>
                                            </TableHead>
                                            <TableHead
                                                class="cursor-pointer select-none"
                                                @click="
                                                    handleSort('first_name')
                                                "
                                            >
                                                <div
                                                    class="flex items-center gap-1.5"
                                                >
                                                    <User
                                                        class="h-4 w-4 text-gray-400"
                                                    />
                                                    Name
                                                    <ChevronsUpDown
                                                        class="h-4 w-4 text-gray-400"
                                                    />
                                                </div>
                                            </TableHead>

                                            <TableHead
                                                class="select-non w-[170px] cursor-pointer whitespace-nowrap"
                                                @click="
                                                    handleSort('position_name')
                                                "
                                            >
                                                <div
                                                    class="flex items-center gap-1.5"
                                                >
                                                    <Package
                                                        class="h-4 w-4 text-gray-400"
                                                    />
                                                    Assigned Asset(s)
                                                </div>
                                            </TableHead>

                                            <TableHead
                                                class="cursor-pointer select-none"
                                                @click="
                                                    handleSort('departments')
                                                "
                                            >
                                                <div
                                                    class="flex items-center gap-1.5"
                                                >
                                                    <Network
                                                        class="h-4 w-4 text-gray-400"
                                                    />
                                                    Unit(s)
                                                </div>
                                            </TableHead>

                                            <TableHead
                                                class="cursor-pointer select-none"
                                                @click="handleSort('status')"
                                            >
                                                <div
                                                    class="flex items-center gap-1"
                                                >
                                                    Status
                                                </div>
                                            </TableHead>

                                            <TableHead> Actions </TableHead>
                                        </TableRow>
                                    </TableHeader>
                                    <TableBody>
                                        <!-- Loading Skeleton -->
                                        <template v-if="isLoading">
                                            <TableRow
                                                v-for="i in props.employees
                                                    .per_page"
                                                :key="`skeleton-${i}`"
                                            >
                                                <TableCell>
                                                    <Skeleton
                                                        class="h-4 w-20"
                                                    />
                                                </TableCell>
                                                <TableCell>
                                                    <div
                                                        class="flex items-center gap-3"
                                                    >
                                                        <Skeleton
                                                            class="h-8 w-8 rounded-full"
                                                        />
                                                        <div class="space-y-2">
                                                            <Skeleton
                                                                class="h-4 w-32"
                                                            />
                                                            <Skeleton
                                                                class="h-3 w-40"
                                                            />
                                                        </div>
                                                    </div>
                                                </TableCell>
                                                <TableCell>
                                                    <Skeleton
                                                        class="h-5 w-24"
                                                    />
                                                </TableCell>
                                                <TableCell>
                                                    <Skeleton
                                                        class="h-5 w-28"
                                                    />
                                                </TableCell>
                                                <TableCell>
                                                    <Skeleton
                                                        class="h-5 w-20"
                                                    />
                                                </TableCell>

                                                <TableCell>
                                                    <Skeleton
                                                        class="h-8 w-8 rounded"
                                                    />
                                                </TableCell>
                                            </TableRow>
                                        </template>

                                        <!-- Empty State -->
                                        <template
                                            v-else-if="!sortedEmployees.length"
                                        >
                                            <TableRow>
                                                <TableCell
                                                    :colspan="7"
                                                    class="h-64 text-center"
                                                >
                                                    <div
                                                        class="flex flex-col items-center justify-center gap-2"
                                                    >
                                                        <SearchX
                                                            class="h-12 w-12 text-gray-400"
                                                        />
                                                        <div
                                                            class="text-lg font-medium text-gray-900"
                                                        >
                                                            No employees found
                                                        </div>
                                                        <p
                                                            class="text-sm text-gray-500"
                                                        >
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
                                                            class="mt-2"
                                                            @click="
                                                                searchQuery = ''
                                                            "
                                                        >
                                                            Clear search
                                                        </Button>
                                                    </div>
                                                </TableCell>
                                            </TableRow>
                                        </template>

                                        <!-- Actual Data -->
                                        <template v-else>
                                            <TableRow
                                                v-for="employee in sortedEmployees"
                                                :key="employee.id"
                                            >
                                                <TableCell
                                                    class="font-medium whitespace-nowrap"
                                                >
                                                    {{ employee.employee_id }}
                                                </TableCell>
                                                <TableCell
                                                    class="flex items-center gap-3 whitespace-nowrap"
                                                >
                                                    <div
                                                        class="flex h-8 w-8 items-center justify-center rounded-full bg-primary/10 text-xs font-medium text-primary"
                                                    >
                                                        {{
                                                            (employee
                                                                .first_name[0] ||
                                                                '') +
                                                            (employee
                                                                .last_name[0] ||
                                                                '')
                                                        }}
                                                    </div>

                                                    <!-- Full name and email -->
                                                    <div class="flex flex-col">
                                                        <!-- Name -->
                                                        <div
                                                            class="font-medium text-gray-900"
                                                        >
                                                            {{
                                                                employee.first_name
                                                                    .toLowerCase()
                                                                    .replace(
                                                                        /(^\w|\s\w)/g,
                                                                        (m) =>
                                                                            m.toUpperCase(),
                                                                    )
                                                            }}

                                                            {{
                                                                employee.middle_name
                                                                    ?.toLowerCase()
                                                                    .replace(
                                                                        /(^\w|\s\w)/g,
                                                                        (m) =>
                                                                            m.toUpperCase(),
                                                                    ) ?? ''
                                                            }}
                                                            {{
                                                                employee.last_name
                                                                    .toLowerCase()
                                                                    .replace(
                                                                        /(^\w|\s\w)/g,
                                                                        (m) =>
                                                                            m.toUpperCase(),
                                                                    )
                                                            }}
                                                        </div>
                                                        <!-- Email -->
                                                        <div
                                                            class="text-xs font-medium text-gray-500"
                                                        >
                                                            {{ employee.email }}
                                                        </div>
                                                    </div>
                                                </TableCell>

                                                <TableCell
                                                    class="whitespace-nowrap"
                                                >
                                                    <!-- No departments -->
                                                    <Badge
                                                        v-if="
                                                            !employee
                                                                .asset_assignments
                                                                ?.length
                                                        "
                                                        variant="default"
                                                    >
                                                        N/A
                                                    </Badge>

                                                    <!-- One or more departments -->
                                                    <template v-else>
                                                        <!-- First department badge with variant -->
                                                        <Badge
                                                            variant="secondary"
                                                        >
                                                            {{
                                                                employee.asset_assignments[0].asset.name
                                                                    .toLowerCase()
                                                                    .replace(
                                                                        /(^\w|\s\w)/g,
                                                                        (m) =>
                                                                            m.toUpperCase(),
                                                                    )
                                                            }}
                                                        </Badge>

                                                        <!-- "+X" badge with shadcn tooltip -->
                                                        <TooltipProvider>
                                                            <Tooltip
                                                                v-if="
                                                                    employee
                                                                        .asset_assignments
                                                                        .length >
                                                                    1
                                                                "
                                                            >
                                                                <TooltipTrigger
                                                                    as-child
                                                                >
                                                                    <Badge
                                                                        class="ml-1 cursor-pointer bg-zinc-400 text-white"
                                                                    >
                                                                        +{{
                                                                            employee
                                                                                .asset_assignments
                                                                                .length -
                                                                            1
                                                                        }}
                                                                    </Badge>
                                                                </TooltipTrigger>

                                                                <TooltipContent
                                                                    side="top"
                                                                    align="start"
                                                                >
                                                                    <div
                                                                        class="max-w-[220px] text-sm"
                                                                    >
                                                                        {{
                                                                            employee.asset_assignments
                                                                                .slice(
                                                                                    1,
                                                                                )
                                                                                .map(
                                                                                    (
                                                                                        d,
                                                                                    ) =>
                                                                                        d
                                                                                            .asset
                                                                                            .name,
                                                                                )
                                                                                .join(
                                                                                    ', ',
                                                                                )
                                                                        }}
                                                                    </div>
                                                                </TooltipContent>
                                                            </Tooltip>
                                                        </TooltipProvider>
                                                    </template>
                                                </TableCell>

                                                <TableCell
                                                    class="whitespace-nowrap"
                                                >
                                                    <!-- No units -->
                                                    <Badge
                                                        v-if="
                                                            !employee
                                                                .asset_assignments
                                                                ?.length
                                                        "
                                                        variant="default"
                                                    >
                                                        N/A
                                                    </Badge>

                                                    <!-- One or more units -->
                                                    <template v-else>
                                                        <!-- First unit -->
                                                        <Badge
                                                            variant="secondary"
                                                        >
                                                            {{
                                                                employee.asset_assignments[0].asset.unit.name
                                                                    .toLowerCase()
                                                                    .replace(
                                                                        /(^\w|\s\w)/g,
                                                                        (m) =>
                                                                            m.toUpperCase(),
                                                                    )
                                                            }}
                                                        </Badge>

                                                        <!-- +X tooltip -->
                                                        <TooltipProvider>
                                                            <Tooltip
                                                                v-if="
                                                                    employee
                                                                        .asset_assignments
                                                                        .length >
                                                                    1
                                                                "
                                                            >
                                                                <TooltipTrigger
                                                                    as-child
                                                                >
                                                                    <Badge
                                                                        class="ml-1 cursor-pointer bg-zinc-400 text-white"
                                                                    >
                                                                        +{{
                                                                            employee
                                                                                .asset_assignments
                                                                                .length -
                                                                            1
                                                                        }}
                                                                    </Badge>
                                                                </TooltipTrigger>

                                                                <TooltipContent
                                                                    side="top"
                                                                    align="start"
                                                                >
                                                                    <div
                                                                        class="max-w-[260px] space-y-1 text-sm"
                                                                    >
                                                                        <div
                                                                            v-for="assignment in employee.asset_assignments"
                                                                            :key="
                                                                                assignment.uuid
                                                                            "
                                                                            class="flex justify-between gap-2"
                                                                        >
                                                                            <span
                                                                                class="font-medium"
                                                                            >
                                                                                {{
                                                                                    assignment
                                                                                        .asset.name
                                                                                        
                                                                                }}
                                                                            </span>
                                                                            <span
                                                                                class="text-muted-foreground"
                                                                            >
                                                                                {{
                                                                                    assignment
                                                                                        .asset.unit.name
                                                                                    
                                                                                }}
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </TooltipContent>
                                                            </Tooltip>
                                                        </TooltipProvider>
                                                    </template>
                                                </TableCell>

                                                <TableCell
                                                    class="whitespace-nowrap"
                                                >
                                                    <Badge
                                                        :variant="
                                                            employee.status ===
                                                            'active'
                                                                ? 'active'
                                                                : employee.status ===
                                                                    'on_leave'
                                                                  ? 'on_leave'
                                                                  : employee.status ===
                                                                      'awol'
                                                                    ? 'awol'
                                                                    : employee.status ===
                                                                        'suspended'
                                                                      ? 'suspended'
                                                                      : employee.status ===
                                                                          'resigned'
                                                                        ? 'resigned'
                                                                        : employee.status ===
                                                                            'terminated'
                                                                          ? 'terminated'
                                                                          : 'default'
                                                        "
                                                        class="flex items-center gap-2"
                                                    >
                                                        {{
                                                            employee.status
                                                                .charAt(0)
                                                                .toUpperCase() +
                                                            employee.status.slice(
                                                                1,
                                                            )
                                                        }}
                                                    </Badge>
                                                </TableCell>

                                                <TableCell>
                                                    <DotDropDownMenuActions
                                                        :item="employee"
                                                        :showView="true"
                                                        :showArchive="true"
                                                        @view="
                                                            handleViewEmployee(
                                                                employee.raw,
                                                            )
                                                        "
                                                        @archive="
                                                            handleArchiveEmployee(
                                                                employee.uuid,
                                                            )
                                                        "
                                                    />
                                                </TableCell>
                                            </TableRow>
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
                       
                </div>
            </div>
        </motion.div>
    </AppLayout>
</template>
