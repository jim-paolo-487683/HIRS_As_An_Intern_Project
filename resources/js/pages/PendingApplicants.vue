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
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import AppLayout from '@/layouts/AppLayout.vue';
import { applicant_delete, hiring_index, jobposting_delete } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { BadgePlus, Briefcase, Users } from 'lucide-vue-next';
import { ref } from 'vue';
import { toast } from 'vue-sonner';
import EditApplicationDialogForm from './career/EditApplicationDialogForm.vue';
import CreatePositionDialogForm from './hiring/jobpost/CreatePositionDialogForm.vue';
import EditPositionDialogForm from './hiring/jobpost/EditPositionDialogForm.vue';
import CreateOnBoardingDialogForm from './hiring/onboard/CreateOnboardingDialogForm.vue';
import ViewOnboardingFilesDialog from './hiring/onboard/ViewOnboardingFilesDialog.vue';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Hiring', href: hiring_index().url },
];
const getSubTitle = ref('Posting Position on Public');

const tabs = [
    { label: 'Positions', value: 'positions', icon: Briefcase },
    { label: 'Applicants', value: 'applicants', icon: Users },
];

const departmentColors: Record<string, string> = {
    'INFO TECH': 'bg-slate-200 text-slate-800',
    ACCOUNTING: 'bg-blue-200 text-blue-800',
    ENGINEERING: 'bg-yellow-200 text-yellow-800',
    OPERATIONS: 'bg-purple-200 text-purple-800',
    MARKETING: 'bg-pink-200 text-pink-800',
    HR: 'bg-green-200 text-green-800',
};

const getDepartmentClass = (name: string) => {
    return departmentColors[name?.toUpperCase()] || 'bg-gray-200 text-gray-800';
};

const activeTab = ref(
    new URL(window.location.href).searchParams.get('tab') || 'positions',
);

interface JobPosting {
    id: number;
    position_id: number;
    position: {
        id: number;
        role_name: string;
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

interface Applicant {
    id: number;
    position_posted_id: number;
    positionpost: {
        id: number;
        position: {
            id: number;
            role_name: string;
        };
    };
    first_name: string;
    middle_name: string;
    last_name: string;
    date_of_birth: Date;
    gender: string;
    address: string;
    email: string;
    contact_number: string;
    resume_path: string;
    cover_letter_path: string;
    status: string;
    has_onboarding_files?: boolean;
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

interface PaginationDataApplicants {
    data: Applicant[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

interface Role {
    id: number;
    role_name: string;
    department_id: number;
    slot: number;
}

const props = defineProps<{
    jobPosting: PaginationDataJobPosting;
    applicants: PaginationDataApplicants;
    roles: Role[];
}>();

// Position dialog states
const showCreatePositionDialog = ref(false);
const showEditPositionDialog = ref(false);
const showViewPositionDialog = ref(false);
const selectedPosition = ref<JobPosting | null>(null);

// Applicant dialog states
const showEditApplicantDialog = ref(false);
const showViewApplicantDialog = ref(false);
const selectedApplicant = ref<Applicant | null>(null);

// Onboarding dialog states - FIXED: separate refs
const showCreateOnboardingDialog = ref(false);
const showViewOnboardingDialog = ref(false);
const selectedApplicantID = ref<number | null>(null);
const existingFiles = ref<any>(null);

// Filter states
const positionFilter = ref('all');
const applicantPositionFilter = ref('all');
const applicantStatusFilter = ref('all');

// Position handlers
const handleViewPosition = (position: JobPosting) => {
    selectedPosition.value = position;
    showViewPositionDialog.value = true;
};

const handleEditPosition = (position: JobPosting) => {
    selectedPosition.value = position;
    showEditPositionDialog.value = true;
};

const handleAddPositionClick = () => {
    showCreatePositionDialog.value = true;
};

// Applicant handlers
const handleViewApplicant = (applicant: Applicant) => {
    selectedApplicant.value = applicant;
    showViewApplicantDialog.value = true;
};

const handleEditApplicant = (applicant: Applicant) => {
    selectedApplicant.value = applicant;
    selectedApplicantID.value = applicant.id;
    showEditApplicantDialog.value = true;
};

const handleAddOnboardingFile = (applicant: Applicant) => {
    selectedApplicant.value = applicant;
    selectedApplicantID.value = applicant.id;

    // FIX: correct property
    existingFiles.value = applicant.onboarding_files ?? [];

    showCreateOnboardingDialog.value = true;

    console.log('Passing existing files:', existingFiles.value);
};

const handleViewOnboardingFiles = (applicant: Applicant) => {
    selectedApplicant.value = applicant;
    selectedApplicantID.value = applicant.id;

    existingFiles.value = applicant.onboarding_files ?? [];

    showViewOnboardingDialog.value = true;
};

// Delete handlers with loading state
const deletingPosition = ref<number | null>(null);
const deletingApplicant = ref<number | null>(null);

const handleDeletePosition = (id: number) => {
    deletingPosition.value = id;
    router.delete(jobposting_delete({ jobPosting: id }).url, {
        onSuccess: () => {
            toast.success('Position Deleted', {
                description: 'The record was successfully removed.',
            });
            deletingPosition.value = null;
        },
        onError: () => {
            toast.error('Delete Failed', {
                description: 'Something went wrong. Please try again.',
            });
            deletingPosition.value = null;
        },
    });
};

const handleDeleteApplicant = (id: number) => {
    deletingApplicant.value = id;
    router.delete(applicant_delete({ applicant: id }).url, {
        onSuccess: () => {
            toast.success('Applicant Deleted', {
                description: 'The record was successfully removed.',
            });
            deletingApplicant.value = null;
        },
        onError: () => {
            toast.error('Delete Failed', {
                description: 'Something went wrong. Please try again.',
            });
            deletingApplicant.value = null;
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
        <BaseTitleBar :title="breadcrumbs[0].title" :subtitle="getSubTitle" />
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
                <!-- Header -->
                <div class="mb-4 flex items-center justify-between">
                    <TabsList class="flex space-x-2">
                        <TabsTrigger
                            v-for="tab in tabs"
                            :key="tab.value"
                            :value="tab.value"
                            class="px-3 py-2 whitespace-nowrap"
                        >
                            <div class="flex items-center gap-2">
                                <component :is="tab.icon" class="h-4 w-4" />
                                <span>{{ tab.label }}</span>
                            </div>
                        </TabsTrigger>
                    </TabsList>
                </div>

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
                        Add Position
                    </Button>
                </div>

                <!-- POSITIONS TAB -->
                <TabsContent value="positions" class="mt-4 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <Briefcase class="h-4 w-4 text-muted-foreground" />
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
                        <TableCaption>List of Posted Positions</TableCaption>
                        <TableHeader>
                            <TableRow>
                                <TableHead>ID</TableHead>
                                <TableHead class="min-w-[180px]"
                                    >Position</TableHead
                                >
                                <TableHead class="min-w-[180px]"
                                    >Department</TableHead
                                >
                                <TableHead class="min-w-[180px]"
                                    >Employment Type</TableHead
                                >
                                <TableHead>Status</TableHead>
                                <TableHead class="text-center"
                                    >Actions</TableHead
                                >
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow
                                v-for="position in props.jobPosting.data"
                                :key="position.id"
                            >
                                <TableCell>{{ position.id }}</TableCell>
                                <TableCell>{{
                                    position.position?.role_name || 'N/A'
                                }}</TableCell>
                                <TableCell>
                                    <Badge
                                        v-if="position.position?.department"
                                        :class="
                                            getDepartmentClass(
                                                position.position.department
                                                    .department_name,
                                            )
                                        "
                                    >
                                        {{
                                            position.position.department
                                                .department_name
                                        }}
                                    </Badge>
                                    <span v-else class="text-muted-foreground"
                                        >N/A</span
                                    >
                                </TableCell>
                                <TableCell>{{
                                    position.employment_type
                                }}</TableCell>
                                <TableCell>
                                    <Badge
                                        :class="{
                                            'bg-green-200 text-green-800':
                                                position.status === 'Open',
                                            'bg-red-200 text-red-800':
                                                position.status === 'Closed',
                                            'bg-yellow-200 text-yellow-800':
                                                position.status === 'Pending',
                                        }"
                                    >
                                        {{ position.status }}
                                    </Badge>
                                </TableCell>
                                <TableCell class="text-center">
                                    <DotDropDownMenuActions
                                        :item="position"
                                        :showView="true"
                                        :disabled="
                                            deletingPosition === position.id
                                        "
                                        @view="handleViewPosition(position)"
                                        @edit="handleEditPosition(position)"
                                        @delete="
                                            handleDeletePosition(position.id)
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
                                            goToPage(item.value, 'positions')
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
                :roles="roles"
                @submitted="() => router.reload()"
            />
            <EditPositionDialogForm
                v-model:open="showEditPositionDialog"
                :roles="roles"
                :positions="selectedPosition"
                @submitted="() => router.reload()"
            />

            <!-- Applicant Dialogs -->
            <EditApplicationDialogForm
                v-model:open="showEditApplicantDialog"
                :applicant-id="selectedApplicantID"
                @submitted="() => router.reload()"
            />

            <!-- Onboarding Dialogs - FIXED: separate refs -->
            <CreateOnBoardingDialogForm
                v-model:open="showCreateOnboardingDialog"
                :applicant-id="selectedApplicantID"
                @submitted="() => router.reload()"
            />
            <ViewOnboardingFilesDialog
                v-model:open="showViewOnboardingDialog"
                :existing-files="existingFiles"
                :applicant="selectedApplicant"
            />
        </div>
    </AppLayout>
</template>
