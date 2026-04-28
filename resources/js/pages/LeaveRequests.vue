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
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import AppLayout from '@/layouts/AppLayout.vue';
import { leave_requests } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import {
    BookMarked,
    Briefcase,
    CalendarArrowDown,
    CalendarArrowUp,
    IdCard,
    Network,
    SearchX,
} from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';
import ViewLeaveRequestSheet from './leaverequests/ViewLeaveRequestSheet.vue';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Leave Requests', href: leave_requests().url },
];
const getSubTitle = ref('Manage All Types of Leave Requests');

const tabs = [
    { label: 'Pending', value: 'pending' },
    { label: 'Approved', value: 'approved' },
    { label: 'Rejected', value: 'rejected' },
];

interface TypeOfLeave {
    id: number;
    uuid: string;
    name: string;
    description: string;
    tag: string;
    number_of_day_allowed: number;
}

interface Unit {
    id: number;
    uuid: string;
    type: string;
    name: string;
    code: string;
}

interface Position {
    id: number;
    uuid: string;
    unit_id: string;
    name: string;
    is_fs: boolean;
    unit: Unit;
}

interface Employee {
    id: number;
    uuid: string;
    employee_id: string;
    first_name: string;
    middle_name: string;
    last_name: string;
    email: string;
}

interface LeaveRequest {
    id: number;
    uuid: string;
    employee_id: string;
    approval_chain_id: string;
    type_of_leave_id: string;
    position_id: string;
    purpose_of_leave: string;
    start_date: string;
    end_date: string;
    date_filed: Date;
    employee: Employee;
    position: Position;
}

interface PaginationLeaveRequests {
    data: LeaveRequest[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

const props = defineProps<{
    pending_leave_requests: PaginationLeaveRequests;
    approved_leave_requests: PaginationLeaveRequests;
    rejected_leave_requests: PaginationLeaveRequests;
    types_of_leave: TypeOfLeave[];
    filters?: {
        search?: string;
    };
}>();

const searchQuery = ref(props.filters?.search || '');
const isLoading = ref(false);
let searchTimeout: number | null = null;

watch(searchQuery, (newValue) => {
    if (searchTimeout) clearTimeout(searchTimeout);
    isLoading.value = true;
    searchTimeout = setTimeout(() => {
        router.get(
            leave_requests().url,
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

const selectedLeaveRequest = ref<any>(null);
const isSheetOpen = ref(false);
const activeTab = ref('pending');

const handleApprove = (request: any) => {
    selectedLeaveRequest.value = request;
    isSheetOpen.value = true;
    console.log(selectedLeaveRequest.value)
};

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

const leave_type_map = computed<Record<string, string>>(() => {
    return Object.fromEntries(
        props.types_of_leave.map((type) => [type.uuid, type.name]),
    );
});

const formatRequest = (request: LeaveRequest, status: string = 'pending') => ({
    id: request.id,
    uuid: request.uuid,
    first_name: request.employee.first_name,
    middle_name: request.employee.middle_name,
    last_name: request.employee.last_name,
    email: request.employee.email,
    employee_id: request.employee.employee_id,
    leave_type: leave_type_map.value[request.type_of_leave_id] ?? '—',
    position_name: request.position?.name ?? '-',
    unit_name: request.position?.unit?.name ?? '-',
    purpose: request.purpose_of_leave ?? '-',
    from_date: formatDate(request.start_date),
    to_date: formatDate(request.end_date),
    status: status,
    raw: request,
});

const formatted_pending_leave_requests = computed(() =>
    props.pending_leave_requests.data.map(r => formatRequest(r, 'pending')),
);

const formatted_approved_leave_requests = computed(() =>
    props.approved_leave_requests.data.map(r => formatRequest(r, 'approved')),
);

const formatted_rejected_leave_requests = computed(() =>
    props.rejected_leave_requests.data.map(r => formatRequest(r, 'rejected')),
);

const formatDate = (date: string) => {
    const d = new Date(date);
    const year = d.getFullYear();
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${year}/${month}/${day}`;
};

const formatName = (
    firstName: string,
    middleName: string,
    lastName: string,
) => {
    const capitalize = (str: string) =>
        str.toLowerCase().replace(/(^\w|\s\w)/g, (m) => m.toUpperCase());
    return [
        capitalize(firstName),
        middleName ? capitalize(middleName) : '',
        capitalize(lastName),
    ]
        .filter(Boolean)
        .join(' ');
};
</script>

<template>
    <Head title="Leave Requests" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="px-12 py-6">
            <BaseTitleBar
                :title="breadcrumbs[0].title"
                :subtitle="getSubTitle"
            />

            <div class="mt-6 flex flex-col gap-6 px-6">
                <Tabs v-model="activeTab">
                    <div class="mb-4 flex items-center justify-between">
                        <TabsList class="flex space-x-2">
                            <TabsTrigger
                                v-for="tab in tabs"
                                :key="tab.value"
                                :value="tab.value"
                                class="px-3 py-2 whitespace-nowrap"
                            >
                                {{ tab.label }}
                            </TabsTrigger>
                        </TabsList>
                    </div>

                    <div class="mb-4">
                        <BaseSearch
                            v-model="searchQuery"
                            placeholder="Search by name, ID, or leave details..."
                            class="w-full sm:w-96"
                        />
                    </div>

                    <div v-if="isLoading" class="space-y-4">
                        <div
                            v-for="i in 5"
                            :key="`skeleton-${i}`"
                            class="flex items-center space-x-4 rounded-lg border p-4"
                        >
                            <Skeleton class="h-12 w-12 rounded-full" />
                            <div class="flex-1 space-y-2">
                                <Skeleton class="h-4 w-1/4" />
                                <Skeleton class="h-4 w-1/2" />
                            </div>
                            <Skeleton class="h-8 w-24" />
                        </div>
                    </div>

                    <template v-else>
                        <!-- PENDING TAB -->
                        <TabsContent value="pending" class="mt-4 space-y-4">
                            <div
                                v-if="!formatted_pending_leave_requests.length"
                                class="flex flex-col items-center justify-center rounded-lg border border-dashed py-20"
                            >
                                <SearchX class="mb-3 h-12 w-12 text-gray-400" />
                                <h3 class="text-lg font-medium text-gray-900">
                                    No pending requests found
                                </h3>
                                <p class="mb-4 text-sm text-gray-500">
                                    {{
                                        searchQuery
                                            ? `No results for "${searchQuery}"`
                                            : 'No pending leave requests available'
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

                            <div v-else>
                                <Table>
                                    <TableHeader>
                                        <TableRow>
                                            <TableHead
                                                ><div
                                                    class="flex items-center gap-1.5"
                                                >
                                                    <IdCard
                                                        class="h-4 w-4"
                                                    />Employee ID
                                                </div></TableHead
                                            >
                                            <TableHead>Name</TableHead>
                                            <TableHead
                                                ><div
                                                    class="flex items-center gap-1.5"
                                                >
                                                    <BookMarked
                                                        class="h-4 w-4"
                                                    />Leave Type
                                                </div></TableHead
                                            >
                                            <TableHead
                                                ><div
                                                    class="flex items-center gap-1.5"
                                                >
                                                    <Briefcase
                                                        class="h-4 w-4"
                                                    />Position
                                                </div></TableHead
                                            >
                                            <TableHead
                                                ><div
                                                    class="flex items-center gap-1.5"
                                                >
                                                    <Network
                                                        class="h-4 w-4"
                                                    />Unit
                                                </div></TableHead
                                            >
                                            <TableHead>
                                                <div
                                                    class="flex items-center gap-2 pl-8 whitespace-nowrap"
                                                >
                                                    <CalendarArrowUp
                                                        class="h-4 w-4 text-muted-foreground"
                                                    />
                                                    <span class="font-medium"
                                                        >From</span
                                                    >
                                                    <span
                                                        class="mx-1 text-muted-foreground"
                                                        >–</span
                                                    >
                                                    <CalendarArrowDown
                                                        class="h-4 w-4 text-muted-foreground"
                                                    />
                                                    <span class="font-medium"
                                                        >To</span
                                                    >
                                                </div>
                                            </TableHead>
                                            <TableHead>Actions</TableHead>
                                        </TableRow>
                                    </TableHeader>
                                    <TableBody>
                                        <TableRow
                                            v-for="request in formatted_pending_leave_requests"
                                            :key="request.id"
                                        >
                                            <TableCell
                                                class="font-medium whitespace-nowrap"
                                                >{{
                                                    request.employee_id
                                                }}</TableCell
                                            >
                                            <TableCell
                                                class="flex items-center gap-3 whitespace-nowrap"
                                            >
                                                <div
                                                    class="flex h-8 w-8 items-center justify-center rounded-full bg-primary/10 text-xs font-medium text-primary"
                                                >
                                                    {{
                                                        (request
                                                            .first_name[0] ||
                                                            '') +
                                                        (request.last_name[0] ||
                                                            '')
                                                    }}
                                                </div>
                                                <div class="flex flex-col">
                                                    <div
                                                        class="font-medium text-gray-900"
                                                    >
                                                        {{
                                                            formatName(
                                                                request.first_name,
                                                                request.middle_name,
                                                                request.last_name,
                                                            )
                                                        }}
                                                    </div>
                                                    <div
                                                        class="text-xs font-medium text-gray-500"
                                                    >
                                                        {{ request.email }}
                                                    </div>
                                                </div>
                                            </TableCell>
                                            <TableCell
                                                class="whitespace-nowrap"
                                                >{{
                                                    request.leave_type
                                                }}</TableCell
                                            >
                                            <TableCell
                                                class="whitespace-nowrap"
                                                >{{
                                                    request.position_name
                                                }}</TableCell
                                            >
                                            <TableCell
                                                class="whitespace-nowrap"
                                                >{{
                                                    request.unit_name
                                                }}</TableCell
                                            >
                                            <TableCell
                                                class="text-center font-medium"
                                            >
                                                <div
                                                    class="flex items-center gap-2 whitespace-nowrap"
                                                >
                                                    <span
                                                        class="min-w-[90px] text-right"
                                                        >{{
                                                            request.from_date
                                                        }}</span
                                                    >
                                                    <span
                                                        class="text-muted-foreground"
                                                        >–</span
                                                    >
                                                    <span
                                                        class="min-w-[90px] text-left"
                                                        >{{
                                                            request.to_date
                                                        }}</span
                                                    >
                                                </div>
                                            </TableCell>
                                            <TableCell>
                                                <DotDropDownMenuActions
                                                    :item="request"
                                                    :showView="true"
                                                    @view="
                                                        handleApprove(request)
                                                    "
                                                />
                                            </TableCell>
                                        </TableRow>
                                    </TableBody>
                                </Table>

                                <div
                                    v-if="
                                        props.pending_leave_requests.total > 0
                                    "
                                    class="mt-4 border-t pt-4"
                                >
                                    <Pagination
                                        v-slot="{ page }"
                                        :items-per-page="
                                            props.pending_leave_requests
                                                .per_page
                                        "
                                        :total="
                                            props.pending_leave_requests.total
                                        "
                                        :default-page="
                                            props.pending_leave_requests
                                                .current_page
                                        "
                                    >
                                        <PaginationContent v-slot="{ items }">
                                            <PaginationPrevious
                                                :disabled="
                                                    props.pending_leave_requests
                                                        .current_page === 1 ||
                                                    isLoading
                                                "
                                                @click="
                                                    props.pending_leave_requests
                                                        .prev_page_url &&
                                                    !isLoading &&
                                                    handlePagination(
                                                        props
                                                            .pending_leave_requests
                                                            .prev_page_url,
                                                    )
                                                "
                                            />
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
                                                        props
                                                            .pending_leave_requests
                                                            .current_page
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
                                            <PaginationNext
                                                :disabled="
                                                    props.pending_leave_requests
                                                        .current_page ===
                                                        props
                                                            .pending_leave_requests
                                                            .last_page ||
                                                    isLoading
                                                "
                                                @click="
                                                    props.pending_leave_requests
                                                        .next_page_url &&
                                                    !isLoading &&
                                                    handlePagination(
                                                        props
                                                            .pending_leave_requests
                                                            .next_page_url,
                                                    )
                                                "
                                            />
                                        </PaginationContent>
                                    </Pagination>
                                </div>
                            </div>
                        </TabsContent>

                        <!-- APPROVED TAB (same structure as pending) -->
                        <TabsContent value="approved" class="mt-4 space-y-4">
                            <!-- Copy pending tab structure, change to formatted_approved_leave_requests and approved_leave_requests -->
                            <div
                                v-if="!formatted_approved_leave_requests.length"
                                class="flex flex-col items-center justify-center rounded-lg border border-dashed py-20"
                            >
                                <SearchX class="mb-3 h-12 w-12 text-gray-400" />
                                <h3 class="text-lg font-medium text-gray-900">
                                    No approved requests found
                                </h3>
                                <p class="mb-4 text-sm text-gray-500">
                                    {{
                                        searchQuery
                                            ? `No results for "${searchQuery}"`
                                            : 'No approved leave requests available'
                                    }}
                                </p>
                                <Button
                                    v-if="searchQuery"
                                    variant="outline"
                                    size="sm"
                                    @click="searchQuery = ''"
                                    >Clear search</Button
                                >
                            </div>
                            <div v-else>
                                <Table>
                                    <TableHeader>
                                        <TableRow>
                                            <TableHead
                                                ><div
                                                    class="flex items-center gap-1.5"
                                                >
                                                    <IdCard
                                                        class="h-4 w-4"
                                                    />Employee ID
                                                </div></TableHead
                                            >
                                            <TableHead>Name</TableHead>
                                            <TableHead
                                                ><div
                                                    class="flex items-center gap-1.5"
                                                >
                                                    <BookMarked
                                                        class="h-4 w-4"
                                                    />Leave Type
                                                </div></TableHead
                                            >
                                            <TableHead
                                                ><div
                                                    class="flex items-center gap-1.5"
                                                >
                                                    <Briefcase
                                                        class="h-4 w-4"
                                                    />Position
                                                </div></TableHead
                                            >
                                            <TableHead
                                                ><div
                                                    class="flex items-center gap-1.5"
                                                >
                                                    <Network
                                                        class="h-4 w-4"
                                                    />Unit
                                                </div></TableHead
                                            >
                                            <TableHead>
                                                <div
                                                    class="flex items-center gap-2 pl-8 whitespace-nowrap"
                                                >
                                                    <CalendarArrowUp
                                                        class="h-4 w-4 text-muted-foreground"
                                                    />
                                                    <span class="font-medium"
                                                        >From</span
                                                    >
                                                    <span
                                                        class="mx-1 text-muted-foreground"
                                                        >–</span
                                                    >
                                                    <CalendarArrowDown
                                                        class="h-4 w-4 text-muted-foreground"
                                                    />
                                                    <span class="font-medium"
                                                        >To</span
                                                    >
                                                </div>
                                            </TableHead>
                                            <TableHead>Actions</TableHead>
                                        </TableRow>
                                    </TableHeader>
                                    <TableBody>
                                        <TableRow
                                            v-for="request in formatted_approved_leave_requests"
                                            :key="request.id"
                                        >
                                            <TableCell
                                                class="font-medium whitespace-nowrap"
                                                >{{
                                                    request.employee_id
                                                }}</TableCell
                                            >
                                            <TableCell
                                                class="flex items-center gap-3 whitespace-nowrap"
                                            >
                                                <div
                                                    class="flex h-8 w-8 items-center justify-center rounded-full bg-primary/10 text-xs font-medium text-primary"
                                                >
                                                    {{
                                                        (request
                                                            .first_name[0] ||
                                                            '') +
                                                        (request.last_name[0] ||
                                                            '')
                                                    }}
                                                </div>
                                                <div class="flex flex-col">
                                                    <div
                                                        class="font-medium text-gray-900"
                                                    >
                                                        {{
                                                            formatName(
                                                                request.first_name,
                                                                request.middle_name,
                                                                request.last_name,
                                                            )
                                                        }}
                                                    </div>
                                                    <div
                                                        class="text-xs font-medium text-gray-500"
                                                    >
                                                        {{ request.email }}
                                                    </div>
                                                </div>
                                            </TableCell>
                                            <TableCell
                                                class="whitespace-nowrap"
                                                >{{
                                                    request.leave_type
                                                }}</TableCell
                                            >
                                            <TableCell
                                                class="whitespace-nowrap"
                                                >{{
                                                    request.position_name
                                                }}</TableCell
                                            >
                                            <TableCell
                                                class="whitespace-nowrap"
                                                >{{
                                                    request.unit_name
                                                }}</TableCell
                                            >
                                            <TableCell
                                                class="text-center font-medium"
                                            >
                                                <div
                                                    class="flex items-center gap-2 whitespace-nowrap"
                                                >
                                                    <span
                                                        class="min-w-[90px] text-right"
                                                        >{{
                                                            request.from_date
                                                        }}</span
                                                    >
                                                    <span
                                                        class="text-muted-foreground"
                                                        >–</span
                                                    >
                                                    <span
                                                        class="min-w-[90px] text-left"
                                                        >{{
                                                            request.to_date
                                                        }}</span
                                                    >
                                                </div>
                                            </TableCell>
                                            <TableCell>
                                                <DotDropDownMenuActions
                                                    :item="request"
                                                    :showView="true"
                                                    :showDelete="false"
                                                    @view="
                                                        handleApprove(request)
                                                    "
                                                />
                                            </TableCell>
                                        </TableRow>
                                    </TableBody>
                                </Table>

                                <div
                                    v-if="
                                        props.approved_leave_requests.total > 0
                                    "
                                    class="mt-4 border-t pt-4"
                                >
                                    <Pagination
                                        v-slot="{ page }"
                                        :items-per-page="
                                            props.approved_leave_requests
                                                .per_page
                                        "
                                        :total="
                                            props.approved_leave_requests.total
                                        "
                                        :default-page="
                                            props.approved_leave_requests
                                                .current_page
                                        "
                                    >
                                        <PaginationContent v-slot="{ items }">
                                            <PaginationPrevious
                                                :disabled="
                                                    props
                                                        .approved_leave_requests
                                                        .current_page === 1 ||
                                                    isLoading
                                                "
                                                @click="
                                                    props
                                                        .approved_leave_requests
                                                        .prev_page_url &&
                                                    !isLoading &&
                                                    handlePagination(
                                                        props
                                                            .approved_leave_requests
                                                            .prev_page_url,
                                                    )
                                                "
                                            />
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
                                                        props
                                                            .approved_leave_requests
                                                            .current_page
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
                                            <PaginationNext
                                                :disabled="
                                                    props
                                                        .approved_leave_requests
                                                        .current_page ===
                                                        props
                                                            .approved_leave_requests
                                                            .last_page ||
                                                    isLoading
                                                "
                                                @click="
                                                    props
                                                        .approved_leave_requests
                                                        .next_page_url &&
                                                    !isLoading &&
                                                    handlePagination(
                                                        props
                                                            .approved_leave_requests
                                                            .next_page_url,
                                                    )
                                                "
                                            />
                                        </PaginationContent>
                                    </Pagination>
                                </div>
                            </div>
                        </TabsContent>

                        <!-- REJECTED TAB (same structure) -->
                        <TabsContent value="rejected" class="mt-4 space-y-4">
                            <div
                                v-if="!formatted_rejected_leave_requests.length"
                                class="flex flex-col items-center justify-center rounded-lg border border-dashed py-20"
                            >
                                <SearchX class="mb-3 h-12 w-12 text-gray-400" />
                                <h3 class="text-lg font-medium text-gray-900">
                                    No rejected requests found
                                </h3>
                                <p class="mb-4 text-sm text-gray-500">
                                    {{
                                        searchQuery
                                            ? `No results for "${searchQuery}"`
                                            : 'No rejected leave requests available'
                                    }}
                                </p>
                                <Button
                                    v-if="searchQuery"
                                    variant="outline"
                                    size="sm"
                                    @click="searchQuery = ''"
                                    >Clear search</Button
                                >
                            </div>
                            <div v-else>
                                <Table>
                                    <TableHeader>
                                        <TableRow>
                                            <TableHead
                                                ><div
                                                    class="flex items-center gap-1.5"
                                                >
                                                    <IdCard
                                                        class="h-4 w-4"
                                                    />Employee ID
                                                </div></TableHead
                                            >
                                            <TableHead>Name</TableHead>
                                            <TableHead
                                                ><div
                                                    class="flex items-center gap-1.5"
                                                >
                                                    <BookMarked
                                                        class="h-4 w-4"
                                                    />Leave Type
                                                </div></TableHead
                                            >
                                            <TableHead
                                                ><div
                                                    class="flex items-center gap-1.5"
                                                >
                                                    <Briefcase
                                                        class="h-4 w-4"
                                                    />Position
                                                </div></TableHead
                                            >
                                            <TableHead
                                                ><div
                                                    class="flex items-center gap-1.5"
                                                >
                                                    <Network
                                                        class="h-4 w-4"
                                                    />Unit
                                                </div></TableHead
                                            >
                                            <TableHead>
                                                <div
                                                    class="flex items-center gap-2 pl-8 whitespace-nowrap"
                                                >
                                                    <CalendarArrowUp
                                                        class="h-4 w-4 text-muted-foreground"
                                                    />
                                                    <span class="font-medium"
                                                        >From</span
                                                    >
                                                    <span
                                                        class="mx-1 text-muted-foreground"
                                                        >–</span
                                                    >
                                                    <CalendarArrowDown
                                                        class="h-4 w-4 text-muted-foreground"
                                                    />
                                                    <span class="font-medium"
                                                        >To</span
                                                    >
                                                </div>
                                            </TableHead>
                                            <TableHead>Actions</TableHead>
                                        </TableRow>
                                    </TableHeader>
                                    <TableBody>
                                        <TableRow
                                            v-for="request in formatted_rejected_leave_requests"
                                            :key="request.id"
                                        >
                                            <TableCell
                                                class="font-medium whitespace-nowrap"
                                                >{{
                                                    request.employee_id
                                                }}</TableCell
                                            >
                                            <TableCell
                                                class="flex items-center gap-3 whitespace-nowrap"
                                            >
                                                <div
                                                    class="flex h-8 w-8 items-center justify-center rounded-full bg-primary/10 text-xs font-medium text-primary"
                                                >
                                                    {{
                                                        (request
                                                            .first_name[0] ||
                                                            '') +
                                                        (request.last_name[0] ||
                                                            '')
                                                    }}
                                                </div>
                                                <div class="flex flex-col">
                                                    <div
                                                        class="font-medium text-gray-900"
                                                    >
                                                        {{
                                                            formatName(
                                                                request.first_name,
                                                                request.middle_name,
                                                                request.last_name,
                                                            )
                                                        }}
                                                    </div>
                                                    <div
                                                        class="text-xs font-medium text-gray-500"
                                                    >
                                                        {{ request.email }}
                                                    </div>
                                                </div>
                                            </TableCell>
                                            <TableCell
                                                class="whitespace-nowrap"
                                                >{{
                                                    request.leave_type
                                                }}</TableCell
                                            >
                                            <TableCell
                                                class="whitespace-nowrap"
                                                >{{
                                                    request.position_name
                                                }}</TableCell
                                            >
                                            <TableCell
                                                class="whitespace-nowrap"
                                                >{{
                                                    request.unit_name
                                                }}</TableCell
                                            >
                                            <TableCell
                                                class="text-center font-medium"
                                            >
                                                <div
                                                    class="flex items-center gap-2 whitespace-nowrap"
                                                >
                                                    <span
                                                        class="min-w-[90px] text-right"
                                                        >{{
                                                            request.from_date
                                                        }}</span
                                                    >
                                                    <span
                                                        class="text-muted-foreground"
                                                        >–</span
                                                    >
                                                    <span
                                                        class="min-w-[90px] text-left"
                                                        >{{
                                                            request.to_date
                                                        }}</span
                                                    >
                                                </div>
                                            </TableCell>
                                            <TableCell>
                                                <DotDropDownMenuActions
                                                    :item="request"
                                                    :showView="true"
                                                    :showDelete="false"
                                                    @view="
                                                        handleApprove(request)
                                                    "
                                                />
                                            </TableCell>
                                        </TableRow>
                                    </TableBody>
                                </Table>

                                <div
                                    v-if="
                                        props.rejected_leave_requests.total > 0
                                    "
                                    class="mt-4 border-t pt-4"
                                >
                                    <Pagination
                                        v-slot="{ page }"
                                        :items-per-page="
                                            props.rejected_leave_requests
                                                .per_page
                                        "
                                        :total="
                                            props.rejected_leave_requests.total
                                        "
                                        :default-page="
                                            props.rejected_leave_requests
                                                .current_page
                                        "
                                    >
                                        <PaginationContent v-slot="{ items }">
                                            <PaginationPrevious
                                                :disabled="
                                                    props
                                                        .rejected_leave_requests
                                                        .current_page === 1 ||
                                                    isLoading
                                                "
                                                @click="
                                                    props
                                                        .rejected_leave_requests
                                                        .prev_page_url &&
                                                    !isLoading &&
                                                    handlePagination(
                                                        props
                                                            .rejected_leave_requests
                                                            .prev_page_url,
                                                    )
                                                "
                                            />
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
                                                        props
                                                            .rejected_leave_requests
                                                            .current_page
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
                                            <PaginationNext
                                                :disabled="
                                                    props
                                                        .rejected_leave_requests
                                                        .current_page ===
                                                        props
                                                            .rejected_leave_requests
                                                            .last_page ||
                                                    isLoading
                                                "
                                                @click="
                                                    props
                                                        .rejected_leave_requests
                                                        .next_page_url &&
                                                    !isLoading &&
                                                    handlePagination(
                                                        props
                                                            .rejected_leave_requests
                                                            .next_page_url,
                                                    )
                                                "
                                            />
                                        </PaginationContent>
                                    </Pagination>
                                </div>
                            </div>
                        </TabsContent>
                    </template>
                </Tabs>
            </div>

            <ViewLeaveRequestSheet
                v-model:open="isSheetOpen"
                :request="selectedLeaveRequest"
            />
        </div>
    </AppLayout>
</template>