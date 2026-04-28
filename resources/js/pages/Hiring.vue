<script setup lang="ts">
import BaseSearch from '@/components/BaseSearch.vue';
import BaseTitleBar from '@/components/BaseTitleBar.vue';
import DotDropDownMenuActions from '@/components/DotDropDownMenuActions.vue';
import Badge from '@/components/ui/badge/Badge.vue';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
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
    TableCaption,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { Tabs, TabsContent } from '@/components/ui/tabs';
import AppLayout from '@/layouts/AppLayout.vue';
import { hiring, jobposting_delete } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import {
    BadgePlus,
    Briefcase,
    BriefcaseBusiness,
    Building2,
} from 'lucide-vue-next';
import { ref } from 'vue';
import { toast } from 'vue-sonner';
import CreatePositionDialogForm from './hiring/positionpost/CreatePostDialogForm.vue';
import EditPositionDialogForm from './hiring/positionpost/EditPostDialogForm.vue';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Position Postings', href: hiring().url },
];
const getSubTitle = ref(
    'Manage and publish open positions for public applicants',
);

const activeTab = ref(
    new URL(window.location.href).searchParams.get('tab') || 'positions',
);

interface JobPosting {
    id: number;
    uuid: string;
    position_id: number;
    position: {
        id: number;
        position_name: string;
        department: {
            id: number;
            department_name: string;
        };
    };
    description: string;
    employment_type: string;
    experience_required: string;
    salary_range: string;
    status: string;
}

interface PaginationDataJobPosting {
    data: JobPosting[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

interface Position {
    id: number;
    uuid: string;
    position_name: string;
    department_id: number;
    slot: number;
}

const props = defineProps<{
    jobPosting: PaginationDataJobPosting;
    positions: Position[];
}>();

// Position dialog states
const showCreatePositionDialog = ref(false);
const showEditPositionDialog = ref(false);
const showViewPositionDialog = ref(false);
const selectedPosition = ref<JobPosting | null>(null);

// Filter states
const positionFilter = ref('all');

// Position handlers
const handleViewPosition = (position: JobPosting) => {
    selectedPosition.value = position;
    showViewPositionDialog.value = true;
};

const handleEditPosition = (position: JobPosting) => {
    selectedPosition.value = position;
    showEditPositionDialog.value = true;
    console.log(position);
};

const handleAddPositionClick = () => {
    showCreatePositionDialog.value = true;
};

// Delete handlers with loading state

const handleDeletePosition = (uuid: string) => {
    router.delete(jobposting_delete({ jobPosting: uuid }).url, {
        onSuccess: () => {
            toast.success('Position Deleted', {
                description: 'The record was successfully removed.',
            });
        },
        onError: () => {
            toast.error('Delete Failed', {
                description: 'Something went wrong. Please try again.',
            });
        },
    });
};

// Pagination helpers - FIXED syntax error
const goToPage = (page: number, type: 'positions' | 'applicants') => {
    router.get(`?page=${page}&tab=${type}`);
};

// Helper to get initials safely
const getInitials = (firstName: string, lastName: string) => {
    const first = firstName?.trim()?.[0]?.toUpperCase() || '';
    const last = lastName?.trim()?.[0]?.toUpperCase() || '';
    return first + last || '?';
};

// Show pagination ellipsis only when needed
const shouldShowEllipsis = (currentPage: number, totalPages: number) => {
    return totalPages > 5;
};
</script>

<template>
    <Head title="Hiring" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="px-12">
            <BaseTitleBar
                :title="breadcrumbs[0].title"
                :subtitle="getSubTitle"
            />
            <div class="flex flex-col gap-6 px-6">
                <Tabs
                    v-model="activeTab"
                    @update:modelValue="
                        (tab) =>
                            router.get(
                                `?tab=${tab}`,
                                {},
                                { preserveState: true, replace: true },
                            )
                    "
                >
                    <!-- Search Bar -->
                    <div class="mt-4 flex justify-between">
                        <BaseSearch :placeholder="`Search ${activeTab}...`" />
                        <Button
                            v-show="activeTab === 'positions'"
                            variant="bridge_digital"
                            class="flex items-center gap-2 bg-gradient-to-r from-[#349083] to-[#e3ea4e] text-white hover:opacity-90"
                            @click="handleAddPositionClick"
                        >
                            <BadgePlus class="h-4 w-4" />
                            Create Position
                        </Button>
                    </div>

                    <!-- POSITIONS TAB -->
                    <TabsContent value="positions" class="mt-4 space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <Briefcase
                                    class="h-4 w-4 text-muted-foreground"
                                />
                                <span
                                    class="text-sm font-medium text-muted-foreground"
                                >
                                    {{ props.jobPosting.total }} positions
                                </span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="text-sm font-medium text-muted-foreground"
                                >
                                    Showing
                                </span>
                                <DropdownMenu>
                                    <DropdownMenuTrigger asChild>
                                        <Button
                                            variant="outline"
                                            size="sm"
                                            class="flex items-center gap-2 capitalize"
                                        >
                                            {{ positionFilter }}
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M19 9l-7 7-7-7"
                                                />
                                            </svg>
                                        </Button>
                                    </DropdownMenuTrigger>
                                    <DropdownMenuContent>
                                        <DropdownMenuItem
                                            @click="positionFilter = 'all'"
                                        >
                                            All
                                        </DropdownMenuItem>
                                        <DropdownMenuItem
                                            @click="positionFilter = 'open'"
                                        >
                                            Open
                                        </DropdownMenuItem>
                                        <DropdownMenuItem
                                            @click="positionFilter = 'closed'"
                                        >
                                            Closed
                                        </DropdownMenuItem>
                                    </DropdownMenuContent>
                                </DropdownMenu>
                            </div>
                        </div>

                        <Table>
                            <TableCaption
                                >List of Posted Positions</TableCaption
                            >
                            <TableHeader>
                                <TableRow>
                                    <!-- <TableHead>Id</TableHead> -->
                                    <TableHead>
                                        <div class="flex items-center gap-1.5">
                                            <BriefcaseBusiness
                                                class="h-4 w-4"
                                            />
                                            Position
                                        </div>
                                    </TableHead>
                                    <TableHead>
                                        <div class="flex items-center gap-2">
                                            <Building2 class="h-4 w-4" />
                                            Department
                                        </div>
                                    </TableHead>
                                    <TableHead class="min-w-[180px]"
                                        >Employment Type</TableHead
                                    >
                                    <TableHead>Status</TableHead>
                                    <TableHead>Actions</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow
                                    v-for="position in props.jobPosting.data"
                                    :key="position.id"
                                >
                                    <!-- <TableCell>{{ position.id }}</TableCell> -->
                                    <TableCell class="font-medium">{{
                                        position.position?.position_name ||
                                        'N/A'
                                    }}</TableCell>
                                    <TableCell>
                                        <Badge
                                            :variant="
                                                position.position?.department
                                                    ?.department_name ===
                                                'Engineering'
                                                    ? 'engineering'
                                                    : position.position
                                                            ?.department
                                                            ?.department_name ===
                                                        'Management'
                                                      ? 'management'
                                                      : position.position
                                                              ?.department
                                                              ?.department_name ===
                                                          'HR'
                                                        ? 'humanresource'
                                                        : position.position
                                                                ?.department
                                                                ?.department_name ===
                                                            'IT'
                                                          ? 'infotech'
                                                          : position.position
                                                                  ?.department
                                                                  ?.department_name ===
                                                              'Finance'
                                                            ? 'finance'
                                                            : 'default'
                                            "
                                        >
                                            {{
                                                position.position?.department
                                                    ?.department_name ?? 'N/A'
                                            }}
                                        </Badge>
                                    </TableCell>

                                    <TableCell class="font-medium">{{
                                        position.employment_type
                                    }}</TableCell>
                                    <TableCell class="font-medium">
                                        <Badge
                                            :variant="
                                                position.status === 'Open'
                                                    ? 'open'
                                                    : position.status ===
                                                        'Closed'
                                                      ? 'closed'
                                                      : position.status ===
                                                          'Pending'
                                                        ? 'pending'
                                                        : 'default'
                                            "
                                        >
                                            {{ position.status }}
                                        </Badge>
                                    </TableCell>
                                    <TableCell>
                                        <DotDropDownMenuActions
                                            :item="position"
                                            :showView="true"
                                            :disabled="
                                                deletingPosition === position.id
                                            "
                                            @view="handleViewPosition(position)"
                                            @edit="handleEditPosition(position)"
                                            @delete="
                                                handleDeletePosition(
                                                    position.uuid,
                                                )
                                            "
                                        />
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>

                        <div class="mt-6 flex justify-center">
                            <Pagination
                                :items-per-page="props.jobPosting.per_page"
                                :total="props.jobPosting.total"
                                :default-page="props.jobPosting.current_page"
                            >
                                <PaginationContent v-slot="{ items }">
                                    <PaginationPrevious
                                        :disabled="
                                            props.jobPosting.current_page === 1
                                        "
                                        @click="
                                            router.get(
                                                props.jobPosting.prev_page_url,
                                            )
                                        "
                                    />
                                    <template
                                        v-for="item in items"
                                        :key="item.value"
                                    >
                                        <PaginationItem
                                            v-if="item.type === 'page'"
                                            :value="item.value"
                                            :is-active="
                                                item.value ===
                                                props.jobPosting.current_page
                                            "
                                            @click="
                                                goToPage(
                                                    item.value,
                                                    'positions',
                                                )
                                            "
                                        >
                                            {{ item.value }}
                                        </PaginationItem>
                                    </template>
                                    <PaginationEllipsis
                                        v-if="
                                            shouldShowEllipsis(
                                                props.jobPosting.current_page,
                                                props.jobPosting.last_page,
                                            )
                                        "
                                    />
                                    <PaginationNext
                                        :disabled="
                                            props.jobPosting.current_page ===
                                            props.jobPosting.last_page
                                        "
                                        @click="
                                            router.get(
                                                props.jobPosting.next_page_url,
                                            )
                                        "
                                    />
                                </PaginationContent>
                            </Pagination>
                        </div>
                    </TabsContent>
                </Tabs>

                <!-- Position Dialogs -->
                <CreatePositionDialogForm
                    v-model:open="showCreatePositionDialog"
                    :positions="positions"
                    @submitted="() => router.reload()"
                />
                <EditPositionDialogForm
                    v-model:open="showEditPositionDialog"
                    :positionss="positions"
                    :positions="selectedPosition"
                    @submitted="() => router.reload()"
                />
            </div>
        </div>
    </AppLayout>
</template>
