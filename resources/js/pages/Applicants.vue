<script setup lang="ts">
import BaseSearch from '@/components/BaseSearch.vue';
import BaseTitleBar from '@/components/BaseTitleBar.vue';
import DotDropDownMenuActions from '@/components/DotDropDownMenuActions.vue';
import Badge from '@/components/ui/badge/Badge.vue';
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
import { applicant_delete, applicants } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { UserCheck,  UserRoundX, Users, UserSearch } from 'lucide-vue-next';
import { ref } from 'vue';
import { toast } from 'vue-sonner';
import EditApplicationDialogForm from './career/EditApplicationDialogForm.vue';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Applicants', href: applicants().url },
];
const getSubTitle = ref('Manage Applicants');

const tabs = [
    { label: 'Pending', value: 'pending', icon: UserSearch },
    { label: 'Accepted', value: 'accepted', icon: UserCheck },
    { label: 'Rejected', value: 'rejected', icon: UserRoundX },
];

const activeTab = ref(
    new URL(window.location.href).searchParams.get('tab') || 'pending',
);

interface Applicant {
    id: number;
    uuid: string;
    position_posted_id: number;
    positionpost: {
        id: number;
        position: {
            id: number;
            position_name: string;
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
    // has_onboarding_files?: boolean;
}

interface PaginationPendingApplicants {
    data: Applicant[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

interface PaginationAcceptedApplicants {
    data: Applicant[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

interface PaginationRejectedApplicants {
    data: Applicant[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

interface Position {
    id: number;
    position_name: string;
    department_id: number;
    slot: number;
}

const props = defineProps<{
    pendingApplicants: PaginationPendingApplicants;
    acceptedApplicants: PaginationAcceptedApplicants;
    rejectedApplicants: PaginationRejectedApplicants;
    position: Position[];
}>();


console.log(props.pendingApplicants.data)


// Applicant dialog states
const showEditApplicantDialog = ref(false);
const selectedApplicant = ref<Applicant | null>(null);
const selectedApplicantID = ref<string | null>(null);

// VIEW APPLICANT
const handleViewApplicant = (applicant: Applicant) => {
    router.visit(`/applicants/${applicant.uuid}`, {
        data: { tab: activeTab.value },
        preserveState: true,
    });
};

const handleEditApplicant = (applicant: Applicant) => {
    selectedApplicant.value = applicant;
    selectedApplicantID.value = applicant.uuid;
    showEditApplicantDialog.value = true;
};


const deletingApplicant = ref<string | null>(null);

const handleDeleteApplicant = (uuid: string) => {
    deletingApplicant.value = uuid;
    router.delete(applicant_delete({ applicant: uuid }).url, {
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
                    </div>
                    <!-- APPLICANTS TAB -->
                    <TabsContent value="pending" class="mt-4 space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <Users class="h-4 w-4 text-muted-foreground" />
                                <span
                                    class="text-sm font-medium text-muted-foreground"
                                >
                                    {{ props.pendingApplicants.total }} Pending
                                    Applicants
                                </span>
                            </div>
                        </div>

                        <Table>
                            <TableCaption>List of Applicants</TableCaption>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>ID</TableHead>
                                    <TableHead class="min-w-[120px]"
                                        >Applying for</TableHead
                                    >
                                    <TableHead class="min-w-[200px]"
                                        >Name</TableHead
                                    >
                                    <TableHead>Gender</TableHead>
                                    <TableHead>Status</TableHead>

                                    <TableHead class="text-center"
                                        >Actions</TableHead
                                    >
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow
                                    v-for="applicant in props.pendingApplicants
                                        .data"
                                    :key="applicant.id"
                                >
                                    <TableCell>{{ applicant.id }}</TableCell>
                                    <TableCell>
                                        {{
                                            applicant.positionpost?.position
                                                ?.position_name || 'N/A'
                                        }}
                                    </TableCell>
                                    <TableCell
                                        class="flex gap-3 px-4 whitespace-nowrap"
                                    >
                                        <div
                                            class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-600 text-sm font-semibold text-white"
                                        >
                                            {{
                                                getInitials(
                                                    applicant.first_name,
                                                    applicant.last_name,
                                                )
                                            }}
                                        </div>
                                        <div class="flex flex-col">
                                            <div
                                                class="font-medium text-gray-900"
                                            >
                                                {{ applicant.first_name }}
                                                {{ applicant.middle_name }}
                                                {{ applicant.last_name }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ applicant.email }}
                                            </div>
                                        </div>
                                    </TableCell>
                                    <TableCell>{{
                                        applicant.gender
                                    }}</TableCell>
                                    <TableCell>
                                        <Badge
                                            :class="{
                                                'bg-green-200 text-green-800':
                                                    applicant.status ===
                                                    'Accepted',
                                                'bg-red-200 text-red-800':
                                                    applicant.status ===
                                                    'Rejected',
                                                'bg-blue-200 text-blue-800':
                                                    applicant.status ===
                                                    'Reviewed',
                                                'bg-yellow-200 text-yellow-800':
                                                    applicant.status ===
                                                    'Pending',
                                            }"
                                        >
                                            {{ applicant.status }}
                                        </Badge>
                                    </TableCell>

                                    <TableCell class="text-center">
                                        <DotDropDownMenuActions
                                            :item="applicant"
                                            :showView="true"
                                       
                                        
                                            @view="
                                                handleViewApplicant(applicant)
                                            "
                                            @edit="
                                                handleEditApplicant(applicant)
                                            "
                                            @delete="
                                                handleDeleteApplicant(
                                                    applicant.uuid
                                                )
                                            "
                                        />
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>

                        <div class="mt-6 flex justify-center">
                            <Pagination
                                :items-per-page="
                                    props.pendingApplicants.per_page
                                "
                                :total="props.pendingApplicants.total"
                                :default-page="
                                    props.pendingApplicants.current_page
                                "
                            >
                                <PaginationContent v-slot="{ items }">
                                    <PaginationPrevious
                                        :disabled="
                                            props.pendingApplicants
                                                .current_page === 1
                                        "
                                        @click="
                                            router.get(
                                                props.pendingApplicants
                                                    .prev_page_url,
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
                                                props.pendingApplicants
                                                    .current_page
                                            "
                                            @click="
                                                goToPage(
                                                    item.value,
                                                    'applicants',
                                                )
                                            "
                                        >
                                            {{ item.value }}
                                        </PaginationItem>
                                    </template>
                                    <PaginationEllipsis
                                        v-if="
                                            shouldShowEllipsis(
                                                props.pendingApplicants
                                                    .current_page,
                                                props.pendingApplicants
                                                    .last_page,
                                            )
                                        "
                                    />
                                    <PaginationNext
                                        :disabled="
                                            props.pendingApplicants
                                                .current_page ===
                                            props.pendingApplicants.last_page
                                        "
                                        @click="
                                            router.get(
                                                props.pendingApplicants
                                                    .next_page_url,
                                            )
                                        "
                                    />
                                </PaginationContent>
                            </Pagination>
                        </div>
                    </TabsContent>

                    <!-- APPLICANTS TAB -->
                    <TabsContent value="accepted" class="mt-4 space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <Users class="h-4 w-4 text-muted-foreground" />
                                <span
                                    class="text-sm font-medium text-muted-foreground"
                                >
                                    {{ props.acceptedApplicants.total }}
                                    Accepted Applicants
                                </span>
                            </div>
                        </div>

                        <Table>
                            <TableCaption>List of Applicants</TableCaption>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>ID</TableHead>
                                    <TableHead class="min-w-[120px]"
                                        >Applying for</TableHead
                                    >
                                    <TableHead class="min-w-[200px]"
                                        >Name</TableHead
                                    >
                                    <TableHead>Gender</TableHead>
                                    <TableHead>Status</TableHead>

                                    <TableHead class="text-center"
                                        >Actions</TableHead
                                    >
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow
                                    v-for="applicant in props.acceptedApplicants
                                        .data"
                                    :key="applicant.id"
                                >
                                    <TableCell>{{ applicant.id }}</TableCell>
                                    <TableCell>
                                        {{
                                            applicant.positionpost?.position
                                                ?.position_name || 'N/A'
                                        }}
                                    </TableCell>
                                    <TableCell
                                        class="flex gap-3 px-4 whitespace-nowrap"
                                    >
                                        <div
                                            class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-600 text-sm font-semibold text-white"
                                        >
                                            {{
                                                getInitials(
                                                    applicant.first_name,
                                                    applicant.last_name,
                                                )
                                            }}
                                        </div>
                                        <div class="flex flex-col">
                                            <div
                                                class="font-medium text-gray-900"
                                            >
                                                {{ applicant.first_name }}
                                                {{ applicant.middle_name }}
                                                {{ applicant.last_name }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ applicant.email }}
                                            </div>
                                        </div>
                                    </TableCell>
                                    <TableCell>{{
                                        applicant.gender
                                    }}</TableCell>
                                    <TableCell>
                                        <Badge
                                            :class="{
                                                'bg-green-200 text-green-800':
                                                    applicant.status ===
                                                    'Accepted',
                                                'bg-red-200 text-red-800':
                                                    applicant.status ===
                                                    'Rejected',
                                                'bg-blue-200 text-blue-800':
                                                    applicant.status ===
                                                    'Reviewed',
                                                'bg-yellow-200 text-yellow-800':
                                                    applicant.status ===
                                                    'Pending',
                                            }"
                                        >
                                            {{ applicant.status }}
                                        </Badge>
                                    </TableCell>

                                    <TableCell class="text-center">
                                        <DotDropDownMenuActions
                                            :item="applicant"
                                            :showView="true"
                                            @view="
                                                handleViewApplicant(applicant)
                                            "
                                            @edit="
                                                handleEditApplicant(applicant)
                                            "
                                            @delete="
                                                handleDeleteApplicant(
                                                    applicant.uuid.toString()
                                                )
                                            "
                                        />
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>

                        <div class="mt-6 flex justify-center">
                            <Pagination
                                :items-per-page="
                                    props.acceptedApplicants.per_page
                                "
                                :total="props.acceptedApplicants.total"
                                :default-page="
                                    props.acceptedApplicants.current_page
                                "
                            >
                                <PaginationContent v-slot="{ items }">
                                    <PaginationPrevious
                                        :disabled="
                                            props.acceptedApplicants
                                                .current_page === 1
                                        "
                                        @click="
                                            router.get(
                                                props.acceptedApplicants
                                                    .prev_page_url,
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
                                                props.acceptedApplicants
                                                    .current_page
                                            "
                                            @click="
                                                goToPage(
                                                    item.value,
                                                    'applicants',
                                                )
                                            "
                                        >
                                            {{ item.value }}
                                        </PaginationItem>
                                    </template>
                                    <PaginationEllipsis
                                        v-if="
                                            shouldShowEllipsis(
                                                props.acceptedApplicants
                                                    .current_page,
                                                props.acceptedApplicants
                                                    .last_page,
                                            )
                                        "
                                    />
                                    <PaginationNext
                                        :disabled="
                                            props.acceptedApplicants
                                                .current_page ===
                                            props.acceptedApplicants.last_page
                                        "
                                        @click="
                                            router.get(
                                                props.acceptedApplicants
                                                    .next_page_url,
                                            )
                                        "
                                    />
                                </PaginationContent>
                            </Pagination>
                        </div>
                    </TabsContent>

                    <!-- APPLICANTS TAB -->
                    <TabsContent value="rejected" class="mt-4 space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <Users class="h-4 w-4 text-muted-foreground" />
                                <span
                                    class="text-sm font-medium text-muted-foreground"
                                >
                                    {{ props.rejectedApplicants.total }}
                                    Rejected Applicants
                                </span>
                            </div>
                        </div>

                        <Table>
                            <TableCaption>List of Applicants</TableCaption>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>ID</TableHead>
                                    <TableHead class="min-w-[120px]"
                                        >Applying for</TableHead
                                    >
                                    <TableHead class="min-w-[200px]"
                                        >Name</TableHead
                                    >
                                    <TableHead>Gender</TableHead>
                                    <TableHead>Status</TableHead>

                                    <TableHead class="text-center"
                                        >Actions</TableHead
                                    >
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow
                                    v-for="applicant in props.rejectedApplicants
                                        .data"
                                    :key="applicant.id"
                                >
                                    <TableCell>{{ applicant.id }}</TableCell>
                                    <TableCell>
                                        {{
                                            applicant.positionpost?.position
                                                ?.position_name || 'N/A'
                                        }}
                                    </TableCell>
                                    <TableCell
                                        class="flex gap-3 px-4 whitespace-nowrap"
                                    >
                                        <div
                                            class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-600 text-sm font-semibold text-white"
                                        >
                                            {{
                                                getInitials(
                                                    applicant.first_name,
                                                    applicant.last_name,
                                                )
                                            }}
                                        </div>
                                        <div class="flex flex-col">
                                            <div
                                                class="font-medium text-gray-900"
                                            >
                                                {{ applicant.first_name }}
                                                {{ applicant.middle_name }}
                                                {{ applicant.last_name }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ applicant.email }}
                                            </div>
                                        </div>
                                    </TableCell>
                                    <TableCell>{{
                                        applicant.gender
                                    }}</TableCell>
                                    <TableCell>
                                        <Badge
                                            :class="{
                                                'bg-green-200 text-green-800':
                                                    applicant.status ===
                                                    'Accepted',
                                                'bg-red-200 text-red-800':
                                                    applicant.status ===
                                                    'Rejected',
                                                'bg-blue-200 text-blue-800':
                                                    applicant.status ===
                                                    'Reviewed',
                                                'bg-yellow-200 text-yellow-800':
                                                    applicant.status ===
                                                    'Pending',
                                            }"
                                        >
                                            {{ applicant.status }}
                                        </Badge>
                                    </TableCell>

                                    <TableCell class="text-center">
                                        <DotDropDownMenuActions
                                            :item="applicant"
                                            :showView="true"
                                            @view="
                                                handleViewApplicant(applicant)
                                            "
                                            @edit="
                                                handleEditApplicant(applicant)
                                            "
                                            @delete="
                                                handleDeleteApplicant(
                                                    applicant.uuid,
                                                )
                                            "
                                        />
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>

                        <div class="mt-6 flex justify-center">
                            <Pagination
                                :items-per-page="
                                    props.rejectedApplicants.per_page
                                "
                                :total="props.rejectedApplicants.total"
                                :default-page="
                                    props.rejectedApplicants.current_page
                                "
                            >
                                <PaginationContent v-slot="{ items }">
                                    <PaginationPrevious
                                        :disabled="
                                            props.rejectedApplicants
                                                .current_page === 1
                                        "
                                        @click="
                                            router.get(
                                                props.rejectedApplicants
                                                    .prev_page_url,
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
                                                props.rejectedApplicants
                                                    .current_page
                                            "
                                            @click="
                                                goToPage(
                                                    item.value,
                                                    'applicants',
                                                )
                                            "
                                        >
                                            {{ item.value }}
                                        </PaginationItem>
                                    </template>
                                    <PaginationEllipsis
                                        v-if="
                                            shouldShowEllipsis(
                                                props.rejectedApplicants
                                                    .current_page,
                                                props.rejectedApplicants
                                                    .last_page,
                                            )
                                        "
                                    />
                                    <PaginationNext
                                        :disabled="
                                            props.rejectedApplicants
                                                .current_page ===
                                            props.rejectedApplicants.last_page
                                        "
                                        @click="
                                            router.get(
                                                props.rejectedApplicants
                                                    .next_page_url,
                                            )
                                        "
                                    />
                                </PaginationContent>
                            </Pagination>
                        </div>
                    </TabsContent>
                </Tabs>

                <!-- Applicant Dialogs -->
                <EditApplicationDialogForm
                    v-model:open="showEditApplicantDialog"
                    :applicantId="selectedApplicantID"
                    @submitted="() => router.reload()"
                />
            </div>
        </div>
    </AppLayout>
</template>
