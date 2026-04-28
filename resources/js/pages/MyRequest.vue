<script setup lang="ts">
import BaseSearch from '@/components/BaseSearch.vue';
import BaseTitleBar from '@/components/BaseTitleBar.vue';
import Badge from '@/components/ui/badge/Badge.vue';
import Button from '@/components/ui/button/Button.vue';
import DotDropDownMenuActions from '@/components/DotDropDownMenuActions.vue'
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import {
    AlignLeft,
    BadgePlus,
    BookMarked,
    CalendarArrowDown,
    CalendarArrowUp,
    CalendarX2,
    Clock,
    ClockArrowUp,
    LucideClockArrowDown,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';
import ViewMyLeaveRequestSheet from './my-leave-request/ViewMyLeaveRequestSheet.vue';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import CreateLeaveRequestDialog from './request/CreateLeaveRequestDialog.vue';
import CreateOvertimeRequestDialog from './request/CreateOvertimeRequestDialog.vue';
import { leave_request_destroy } from '@/routes';
import { toast } from 'vue-sonner';

const breadcrumbs = [{ title: 'My Requests', href: '/my-requests' }];
const getSubTitle = ref('Manage leave and overtime requests');

const tabs = [
    {
        label: 'Leave',
        value: 'leave',
        icon: CalendarX2, // clearly represents leave/absence
    },
    {
        label: 'Overtime',
        value: 'overtime',
        icon: Clock, // clearly represents time/overtime
    },
];

interface EmployeePosition {
    id: number;
    uuid: string;
    unit_id: string;
    name: string;
};

interface LeaveRequest {
    id: number;
    uuid: string;
    employee_id: string;
    approval_chain_id: string;
    type_of_leave_id: string;
    purpose_of_leave: string;
    start_date: Date;
    end_date: Date;
    date_filed: Date;
    status_label: string;
    current_step: string;
    role_name: string;
};

interface OvertimeRequest{

}

interface TypeOfLeave{
    id: number;
    uuid: string;
    name: string;
    description: string;
    tag: string
    number_of_day_allowed: number
}

interface EmployeePosition {
    id: number;
    uuid: string;
    unit_id: string;
    name: string;
};

interface LeaveRequest {
    id: number;
    uuid: string;
    employee_id: string;
    approval_chain_id: string;
    type_of_leave_id: string;
    purpose_of_leave: string;
    start_date: Date;
    end_date: Date;
    date_filed: Date;
    status_label: string;
    current_step: string;
    role_name: string;
};

interface OvertimeRequest{

}

interface TypeOfLeave{
    id: number;
    uuid: string;
    name: string;
    description: string;
    tag: string
    number_of_day_allowed: number
}

const activeTab = ref('leave');

const showCreateLeaveRequestDialog = ref(false);
const showCreateOvertimeRequestDialog = ref(false);

const selectedLeaveRequest = ref<any>(null);
const isSheetOpen = ref(false);

const handleView = (request: Object) => {
    selectedLeaveRequest.value = request;
    isSheetOpen.value = true;
}

const handleAddRequest = () => {
    if (activeTab.value === 'leave') showCreateLeaveRequestDialog.value = true;
    else if (activeTab.value === 'overtime')
        showCreateOvertimeRequestDialog.value = true;
};

const handleDeleteLeaveRequest = (uuid: string) => {
    router.delete(leave_request_destroy({leave_request: uuid}).url,
     {
        onSuccess: () => {
            toast.success('Leave Request Deleted', {
                description: 
                    'The record was successfully deleted'
            });
        },
        onError: () => {
            toast.error('Leave Request Deletion Failed', {
                description:
                    'Something went wrong while deleting, Please try again'
            });
        },
    });
}

const buttonLabel = computed(() =>
    activeTab.value === 'leave'
        ? 'Create Leave Request'
        : 'Create Overtime Request',
);

const props = defineProps<{
    leave_requests: LeaveRequest[];
    types_of_leave: TypeOfLeave[];
    overtime_requests: OvertimeRequest[];
    employee_positions: EmployeePosition[];
    user: any;
}>();

const leaveTypeMap = computed<Record<string, string>>(() => {
    return Object.fromEntries(
        props.types_of_leave.map((type) => [type.uuid, type.name]),
    );
});

/**
 * Convert 24-hour time to 12-hour format with AM/PM
 * @param time - Time string in format "HH:MM" (e.g., "14:30")
 * @returns Formatted time string (e.g., "2:30 PM")
 */

// const formatTime = (time: string): string => {
//     if (!time) return '';

//     const [hours, minutes] = time.split(':').map(Number);
//     const period = hours >= 12 ? 'PM' : 'AM';
//     const displayHours = hours % 12 || 12; // Convert 0 to 12 for midnight
//     return `${displayHours}:${minutes.toString().padStart(2, '0')} ${period}`;
// };

const formatDate = (date: string | Date) => {
    if (!date) return '-';

    const d = new Date(date);

    const year = d.getFullYear();
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');

    return `${year}/${month}/${day}`;
};
</script>

<template>
    <Head title="My Requests" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="px-12">
            <BaseTitleBar
                :title="breadcrumbs[0].title"
                :subtitle="getSubTitle"
            />

            <div class="flex flex-col gap-6 px-6">
                <Tabs v-model="activeTab">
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
                                    <component :is="tab.icon" class="h-4 w-4" />
                                    <span>{{ tab.label }}</span>
                                </div>
                            </TabsTrigger>
                        </TabsList>

                        <!-- Tabs -->
                    </div>

                    <!-- Search Bar -->
                    <div class="mt-4 flex justify-between">
                        <BaseSearch :placeholder="`Search ${activeTab}...`" />

                        <Button
                            variant="bridge_digital"
                            @click="handleAddRequest"
                        >
                            <BadgePlus class="h-4 w-4" />
                            {{ buttonLabel }}
                        </Button>
                    </div>

                    <!-- Leave Requests Table -->
                    <TabsContent value="leave" class="mt-4">
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead class="pl-8">
                                        <div class="flex items-center gap-1.5">
                                            <BookMarked class="h-4 w-4" />
                                            Leave Type
                                        </div>
                                    </TableHead>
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
                                            <span class="font-medium">To</span>
                                        </div>
                                    </TableHead>
                                    <TableHead>
                                        <div class="flex items-center gap-1.5">
                                            <AlignLeft class="h-4 w-4" />
                                            Reason
                                        </div>
                                    </TableHead>
                                    <TableHead>
                                        <div class="flex items-center gap-1.5">
                                            Status
                                        </div></TableHead>
                                        <TableHead>
                                        <div class="flex items-center gap-1.5">
                                            Approver
                                        </div></TableHead>
                                        <TableHead>
                                        <div class="flex items-center gap-1.5">
                                            Action
                                        </div></TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow
                                    v-for="request in props.leave_requests"
                                    :key="request.uuid"
                                >
                                    <TableCell class="font-medium">
                                            {{ leaveTypeMap[request.type_of_leave_id] ?? 'Unknown' }}
                                    </TableCell>

                                    <TableCell class="font-medium">
                                        <div
                                            class="flex items-center gap-2 whitespace-nowrap"
                                        >
                                            <span
                                                class="min-w-[90px] text-right"
                                            >
                                                {{ formatDate(request.start_date) }}
                                            </span>
                                            <span class="text-muted-foreground"
                                                >–</span
                                            >
                                            <span
                                                class="min-w-[90px] text-left"
                                            >
                                                {{ formatDate(request.end_date) }}
                                            </span>
                                        </div>
                                    </TableCell>
                                    <TableCell class="font-medium">
                                        {{ request.purpose_of_leave || 'N/A' }}
                                    </TableCell>

                                    <TableCell class="whitespace-nowrap">
                                        <!-- {{ 
                                            request.status_label === 'approved'
                                            ? 'Approved'
                                            : request.status_label === 'rejected'
                                            ? 'Rejected'
                                            : request.status_label === 'pending'
                                            ? 'Pending'
                                            : 'Pending'
                                        }} -->
                                        <Badge
                                                        :variant="
                                                            request.status_label === 'approved'
                                            ? 'approved'
                                            : request.status_label === 'rejected'
                                            ? 'rejected'
                                            : request.status_label === 'pending'
                                            ? 'pending'
                                            : 'pending'
                                                        "
                                                        class="flex items-center gap-2"
                                                    >
                                                        {{
                                                            request.status_label
                                                                .charAt(0)
                                                                .toUpperCase() +
                                                            request.status_label.slice(
                                                                1,
                                                            )
                                                        }}
                                                    </Badge>
                                    </TableCell>
                                    <TableCell class="font-medium">
                                        {{ request.role_name }}
                                    </TableCell>
                                    <!-- Actions -->
                            <TableCell>
                                <DotDropDownMenuActions
                                    :item="{
                                        ...request,
                                        type_of_leave_name: leaveTypeMap[request.type_of_leave_id]
                                        }"
                                    :show-view="true"    
                                    :show-delete-leave-request="true"
                                    @view="handleView(request)"
                                    @delete_leave_request="handleDeleteLeaveRequest(request.uuid)"
                                />
                            </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </TabsContent>

                    <!-- Overtime Requests Table -->
                    <TabsContent value="overtime" class="mt-4">
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>
                                        <div class="flex items-center gap-1.5">
                                            <CalendarArrowDown
                                                class="h-4 w-4"
                                            />
                                            Date
                                        </div>
                                    </TableHead>
                                    <TableHead>
                                        <div
                                            class="flex items-center gap-1.5 pl-8"
                                        >
                                            <ClockArrowUp class="h-4 w-4" />
                                            From
                                            <span class="text-muted-foreground"
                                                >–</span
                                            >
                                            <LucideClockArrowDown
                                                class="h-4 w-4"
                                            />
                                            To
                                        </div>
                                    </TableHead>
                                    <TableHead>
                                        <div class="flex items-center gap-1.5">
                                            <AlignLeft class="h-4 w-4" />
                                            Reason
                                        </div>
                                    </TableHead>
                                    <TableHead>
                                        <div class="flex items-center gap-1.5">
                                            Status
                                        </div></TableHead
                                    >
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow
                                    <!-- v-for="request in props.overtime_requests" -->
                                    <!-- :key="request.uuid" -->
                                >
                                    <TableCell class="font-medium">
                                        <!-- {{ formatDate(request.ot_date) }} -->
                                        <!-- {{ formatDate(request.ot_date) }} -->
                                    </TableCell>

                                    <TableCell class="font-medium">
                                        <div
                                            class="flex items-center gap-2 whitespace-nowrap"
                                        >
                                            <span
                                                class="min-w-[90px] text-right"
                                            >
                                               
                                                <!-- {{
                                                    formatTime(
                                                        request.time_from,
                                                    )
                                                }} -->
                                                
                                            </span>
                                            <span class="text-muted-foreground"
                                                >–</span
                                            >
                                            <span
                                                class="min-w-[90px] text-left"
                                            >
                                               
                                                <!-- {{
                                                    formatTime(request.time_to)
                                                }} -->
                                               
                                            </span>
                                        </div>
                                    </TableCell>
                                    <TableCell class="font-medium">
                                        <!-- {{ request.reason || 'N/A' }} -->
                                        <!-- {{ request.reason || 'N/A' }} -->
                                    </TableCell>

                                    <TableCell class="pl-8 font-medium">
                                        
                                        <!-- <Badge
                                            :variant="
                                                request.status === 'Approved'
                                                    ? 'approved'
                                                    : request.status ===
                                                        'Rejected'
                                                      ? 'rejected'
                                                      : request.status ===
                                                          'Pending'
                                                        ? 'pending'
                                                        : 'default'
                                            "
                                        >
                                            {{ request.status }}
                                        </Badge> -->
                                        
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </TabsContent>
                </Tabs>

                <ViewMyLeaveRequestSheet
                    v-model:open="isSheetOpen"
                    :request="selectedLeaveRequest"
                />

                <!-- Request Dialogs -->
                <CreateLeaveRequestDialog
                    v-model:open="showCreateLeaveRequestDialog"
                    :type_of_leave=props.types_of_leave
                    :employee_positions=props.employee_positions
                    @submitted="() => router.reload()"
                />
                <CreateOvertimeRequestDialog
                    v-model:open="showCreateOvertimeRequestDialog"
                    @submitted="() => router.reload()"
                />
            </div>
        </div>
    </AppLayout>
</template>