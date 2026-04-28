<script setup lang="ts">
import BaseSearch from '@/components/BaseSearch.vue';
import BaseTitleBar from '@/components/BaseTitleBar.vue';
import DotDropDownMenuActions from '@/components/DotDropDownMenuActions.vue';
import Badge from '@/components/ui/badge/Badge.vue';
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
import { position_delete, positions } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import {
    BadgePlus,
    Briefcase,
    Check,
    Hash,
    Network,
    SearchX,
} from 'lucide-vue-next';
import { motion } from 'motion-v';
import { computed, ref, watch } from 'vue';
import { toast } from 'vue-sonner';
import CreatePositionDialog from './positions/CreatePositionDialog.vue';
import EditPositionDialog from './positions/EditPositionDialog.vue';

// Breadcrumbs
const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Positions', href: positions().url },
];
const getSubTitle = ref('Manage Positions');

interface Position {
    uuid: string;
    unit_id: string;
    name: string;
    slots: number;
    is_fs: boolean;
    unit: Unit;
}

interface Unit {
    uuid: string;
    name: string;
    type: string;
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
    positions: PaginationData<Position>;
    units: Unit[];
    filters?: {
        search?: string;
    };
}>();

console.log(props.units);

const handleDeletePosition = (uuid: string) => {
    router.delete(position_delete({ position: uuid }).url, {
        onSuccess: () =>
            toast('Position Deleted', {
                description: 'Record successfully removed.',
            }),
        onError: () =>
            toast('Delete Failed', { description: 'Something went wrong.' }),
    });
};

const formattedPositions = computed(() => {
    return (
        props.positions?.data?.map((position) => ({
            uuid: position.uuid,
            name: position.name,
            unit_name: position.unit?.name,
            unit_type: position.unit?.type,
            slots: position.slots,
            is_fs: position.is_fs,
            raw: position,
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
            positions().url,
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

const showCreatePositionDialog = ref(false);
const showEditPositionDialog = ref(false);
const selectedPosition = ref<Position | undefined>(undefined);

const handleCreatePosition = () => {
    showCreatePositionDialog.value = true;
};

const handleEditPosition = (position: Position) => {
    selectedPosition.value = position;
    showEditPositionDialog.value = true;
};

const unitVariants: Record<string, string> = {
    division: 'division',
    department: 'department',
    area: 'area',
    section: 'section',
};

const getUnitVariant = (type: string) => {
    return unitVariants[type.toLowerCase()] || 'outline';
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
    <Head title="Positions" />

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
                    <!-- Search and Create Button -->
                    <div class="mt-4 flex justify-between">
                        <BaseSearch
                            v-model="searchQuery"
                            placeholder="Search positions..."
                            :disabled="isLoading"
                        />
                        <Button
                            variant="bridge_digital"
                            @click="handleCreatePosition"
                        >
                            <BadgePlus class="h-4 w-4" />
                            Create Position
                        </Button>
                    </div>

                    <!-- Empty State -->
                    <div
                        v-if="!isLoading && formattedPositions.length === 0"
                        class="flex flex-col items-center justify-center rounded-lg border border-dashed p-12 text-center"
                    >
                        <SearchX class="mb-4 h-12 w-12 text-muted-foreground" />
                        <h3 class="mb-2 text-lg font-semibold">
                            No positions found
                        </h3>
                        <p class="mb-4 text-sm text-muted-foreground">
                            {{
                                searchQuery
                                    ? `No results for "${searchQuery}". Try a different search term.`
                                    : 'Get started by creating your first position.'
                            }}
                        </p>
                        <Button
                            v-if="!searchQuery"
                            variant="bridge_digital"
                            @click="handleCreatePosition"
                        >
                            <BadgePlus class="mr-2 h-4 w-4" />
                            Create Position
                        </Button>
                    </div>

                    <!-- Table -->
                    <div v-if="formattedPositions.length > 0">
                        <Table>
                            <TableCaption>
                                Showing
                                <span class="font-medium text-black">
                                    {{ props.positions.data.length }}
                                </span>
                                of
                                <span class="font-medium text-black">
                                    {{ props.positions.total }}
                                </span>
                                positions
                            </TableCaption>

                            <TableHeader>
                                <TableRow>
                                    <TableHead>
                                        <div class="flex items-center gap-2">
                                            <Briefcase
                                                class="h-4 w-4 text-gray-400"
                                            />
                                            Position
                                        </div>
                                    </TableHead>
                                    <TableHead>
                                        <div class="flex items-center gap-2">
                                            <Network class="h-4 w-4" />
                                            Unit
                                        </div>
                                    </TableHead>
                                    <TableHead>
                                        <div class="flex items-center gap-2">
                                            <Hash class="h-4 w-4" />
                                            Slot(s)
                                        </div>
                                    </TableHead>
                                    <TableHead>
                                        <div class="flex items-center gap-2">
                                          
                                            Field Status
                                        </div>
                                    </TableHead>
                                    <TableHead>Actions</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                               <!-- Loading Skeleton -->
                                        <LoadingSkeleton
                                            v-if="isLoading"
                                            :rows="props.positions.per_page"
                                        />

                                <template v-else>
                                    <TableRow
                                        v-for="position in formattedPositions"
                                        :key="position.uuid"
                                    >
                                        <TableCell class="font-medium">
                                            {{ position.name }}
                                        </TableCell>
                                        <TableCell class="font-medium">
                                            <Badge
                                                :variant="
                                                    getUnitVariant(
                                                        position.unit_type,
                                                    ) as any
                                                "
                                            >
                                                {{ position.unit_name }}
                                            </Badge>
                                        </TableCell>
                                        <TableCell class="font-medium">
                                            {{ position.slots }}
                                        </TableCell>
                                        <TableCell class="font-medium">
                                            <Check
                                                v-if="position.is_fs"
                                                class="h-4 w-4"
                                            />
                                            <span v-else>-</span>
                                        </TableCell>
                                        <TableCell>
                                            <DotDropDownMenuActions
                                                :item="position"
                                                :showEdit="true"
                                                :showDelete="true"
                                                @edit="
                                                    handleEditPosition(
                                                        position.raw,
                                                    )
                                                "
                                                @delete="
                                                    handleDeletePosition(
                                                        position.uuid,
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
                            v-if="props.positions.last_page > 1"
                            v-slot="{ page }"
                            :items-per-page="props.positions.per_page"
                            :total="props.positions.total"
                            :default-page="props.positions.current_page"
                            class="mt-4"
                        >
                            <PaginationContent v-slot="{ items }">
                                <!-- Previous -->
                                <PaginationPrevious
                                    :disabled="
                                        props.positions.current_page === 1 ||
                                        isLoading
                                    "
                                    @click="
                                        props.positions.prev_page_url &&
                                        !isLoading &&
                                        handlePagination(
                                            props.positions.prev_page_url,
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
                                            props.positions.current_page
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
                                        props.positions.current_page ===
                                            props.positions.last_page ||
                                        isLoading
                                    "
                                    @click="
                                        props.positions.next_page_url &&
                                        !isLoading &&
                                        handlePagination(
                                            props.positions.next_page_url,
                                        )
                                    "
                                />
                            </PaginationContent>
                        </Pagination>
                    </div>

                    <CreatePositionDialog
                        v-model:open="showCreatePositionDialog"
                        :units="units"
                    />

                    <EditPositionDialog
                        v-if="selectedPosition"
                        v-model:open="showEditPositionDialog"
                        :position="selectedPosition"
                        :units="units"
                    />
                </div>
            </div>
        </motion.div>
    </AppLayout>
</template>
