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
    TableCaption,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import CreateShiftDialog from '@/pages/shifts/CreateShiftDialog.vue';
import { shift_delete, shifts } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { BadgePlus, CalendarSync, Clock, SearchX } from 'lucide-vue-next';
import { motion } from 'motion-v';
import { computed, onUnmounted, ref, watch } from 'vue';
import { toast } from 'vue-sonner';
import CreateScheduleDialogForm from './shifts/CreateScheduleDialogForm.vue';
import ViewScheduleDialog from './shifts/ViewScheduleDialog.vue';
import EditShiftDialog from './shifts/EditShiftDialog.vue';

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Shifts', href: shifts().url }];

const getSubTitle = ref('Manage Shifts and Schedules');

interface ShiftSchedule {
    day_of_week: number;
    is_rest_day: boolean;
    is_flexi: boolean;
    required_am_time_in: string | null;
    required_am_time_out: string | null;
    required_pm_time_in: string | null;
    required_pm_time_out: string | null;
    break_minutes: number;
    grace_period_minutes: number;
    required_hours_per_day: number;
    flexi_time_from: string | null;
    flexi_time_to: string | null;
    cross_midnight: boolean;
}

interface Shift {
    id: number;
    uuid: string;
    name: string;
    has_schedules?: boolean;
    schedules?: Record<string, ShiftSchedule>;
}

interface PaginationData<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

// Props from Inertia
const props = defineProps<{
    shifts: PaginationData<Shift>;
    filters?: {
        search?: string;
    };
}>();

// default comes from backend, NOT fixed value
const activeTab = ref('shifts');

const handleDeleteShift = (uuid: string) => {
    router.delete(shift_delete({ shift: uuid }).url, {
        onSuccess: () =>
            toast('Shift Deleted', {
                description: 'Record successfully removed.',
            }),
        onError: () =>
            toast('Delete Failed', { description: 'Something went wrong.' }),
    });
};

const formattedShifts = computed(() => {
    return (
        props.shifts?.data?.map((shift) => ({
            id: shift.id,
            uuid: shift.uuid,
            name: shift.name,
            has_schedules: shift.has_schedules,
            schedules: shift.schedules, // directly use accessor
            raw: shift,
        })) || []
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
            shifts().url,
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

const showCreateShiftDialog = ref(false);
const showEditShiftDialog = ref(false);
const selectedShift = ref<Shift | undefined>(undefined);
const has_Schedules = ref<any>(null);
const isthere_sched = ref(false);

const handleAddClick = () => {
    showCreateShiftDialog.value = true;
};

const handleEditShift = (shift: Shift) => {
    selectedShift.value = shift;
    showEditShiftDialog.value = true;
};

const showScheduleDialog = ref(false);
const selectedShiftUUID = ref<string>('');
const handleAddSchedule = (uuid: string) => {
    selectedShiftUUID.value = uuid;
    console.log('UUID', selectedShiftUUID);
    // has_Schedules.value = uuid.has_schedules;
    if (has_Schedules.value) {
        isthere_sched.value === true;
    }
    showScheduleDialog.value = true;
};

const showViewScheduleDialog = ref(false);

const handleViewSchedules = (shift: Shift) => {
    selectedShift.value = shift;
    showViewScheduleDialog.value = true;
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
    <Head title="Shifts" />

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
                <div class="flex flex-col gap-6 p-6">
                    <!-- Search Bar and Create Button -->
                    <div class="mt-4 flex justify-between">
                        <BaseSearch
                            v-model="searchQuery"
                            placeholder="Search shifts..."
                            :disabled="isLoading"
                        />
                        <Button
                            variant="bridge_digital"
                            @click="handleAddClick"
                        >
                            <BadgePlus class="h-4 w-4" />
                            Create Shift
                        </Button>
                    </div>

                    <!-- Empty State -->
                    <div
                        v-if="!isLoading && formattedShifts.length === 0"
                        class="flex flex-col items-center justify-center rounded-lg border border-dashed p-12 text-center"
                    >
                        <SearchX class="mb-4 h-12 w-12 text-muted-foreground" />
                        <h3 class="mb-2 text-lg font-semibold">
                            No shifts found
                        </h3>
                        <p class="mb-4 text-sm text-muted-foreground">
                            {{
                                searchQuery
                                    ? `No results for "${searchQuery}". Try a different search term.`
                                    : 'Get started by creating your first shift.'
                            }}
                        </p>
                        <Button
                            v-if="!searchQuery"
                            variant="bridge_digital"
                            @click="handleAddClick"
                        >
                            <BadgePlus class="mr-2 h-4 w-4" />
                            Create Shift
                        </Button>
                    </div>

                    <!-- Shifts Table -->
                    <div v-if="formattedShifts.length > 0">
                        <Table>
                            <TableCaption>
                                Showing
                                <span class="font-medium text-black">
                                    {{ props.shifts.data.length }}
                                </span>
                                of
                                <span class="font-medium text-black">
                                    {{ props.shifts.total }}
                                </span>
                                shifts
                            </TableCaption>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>
                                        <div class="flex items-center gap-2">
                                            <Clock class="h-4 w-4" />
                                            Shift
                                        </div>
                                    </TableHead>
                                    <TableHead>
                                        <div class="flex items-center gap-2">
                                            <CalendarSync class="h-4 w-4" />
                                            Schedules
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
                                            <Skeleton class="h-4 w-[150px]" />
                                        </TableCell>
                                        <TableCell>
                                            <Skeleton class="h-8 w-[100px]" />
                                        </TableCell>
                                        <TableCell>
                                            <Skeleton
                                                class="h-8 w-8 rounded-full"
                                            />
                                        </TableCell>
                                    </TableRow>
                                </template>
                                <template v-else>
                                    <TableRow
                                        v-for="shift in formattedShifts"
                                        :key="shift.uuid"
                                    >
                                        <TableCell class="font-medium">
                                            {{ shift.name }}
                                        </TableCell>
                                        <TableCell>
                                            <Button
                                                v-if="shift.has_schedules"
                                                variant="ghost"
                                                size="sm"
                                                @click="
                                                    handleViewSchedules(
                                                        shift.raw,
                                                    )
                                                "
                                            >
                                                <CalendarSync class="h-4 w-4" />
                                            </Button>
                                            <span
                                                v-else
                                                class="text-sm text-muted-foreground"
                                            >
                                                None
                                            </span>
                                        </TableCell>

                                        <TableCell>
                                            <DotDropDownMenuActions
                                                :item="shift"
                                                :show-view="true"
                                                :show-edit="true"
                                                :show-schedule="true"
                                                @schedule="
                                                    handleAddSchedule(
                                                        shift.uuid,
                                                    )
                                                "
                                                @edit="
                                                    handleEditShift(shift.raw)
                                                "
                                                @delete="
                                                    handleDeleteShift(
                                                        shift.uuid,
                                                    )
                                                "
                                            />
                                        </TableCell>
                                    </TableRow>
                                </template>
                            </TableBody>
                        </Table>

                        <!-- Pagination -->
                        <Pagination
                            v-if="props.shifts.last_page > 1"
                            v-slot="{ page }"
                            :items-per-page="props.shifts.per_page"
                            :total="props.shifts.total"
                            :default-page="props.shifts.current_page"
                            class="mt-4"
                        >
                            <PaginationContent v-slot="{ items }">
                                <!-- Previous -->
                                <PaginationPrevious
                                    :disabled="
                                        props.shifts.current_page === 1 ||
                                        isLoading
                                    "
                                    @click="
                                        props.shifts.prev_page_url &&
                                        !isLoading &&
                                        handlePagination(
                                            props.shifts.prev_page_url,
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
                                            props.shifts.current_page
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
                                        props.shifts.current_page ===
                                            props.shifts.last_page || isLoading
                                    "
                                    @click="
                                        props.shifts.next_page_url &&
                                        !isLoading &&
                                        handlePagination(
                                            props.shifts.next_page_url,
                                        )
                                    "
                                />
                            </PaginationContent>
                        </Pagination>
                    </div>

                    <!-- Shift Create Dialog -->
                    <CreateShiftDialog v-model:open="showCreateShiftDialog" />

                    <EditShiftDialog
                        v-if="selectedShift"
                        v-model:open="showEditShiftDialog"
                        :shift="selectedShift"
                    />

                    <CreateScheduleDialogForm
                        v-model:open="showScheduleDialog"
                        :shiftUUID="selectedShiftUUID"
                        :existing-schedules="has_Schedules"
                        :isthere_sched="isthere_sched"
                    />

                    <ViewScheduleDialog
                        v-model:open="showViewScheduleDialog"
                        :shift="selectedShift"
                    />
                </div>
            </div>
        </motion.div>
    </AppLayout>
</template>
