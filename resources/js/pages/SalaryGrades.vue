<script setup lang="ts">
import BaseSearch from '@/components/BaseSearch.vue';
import DotDropDownMenuActions from '@/components/DotDropDownMenuActions.vue';
import {
    Table,
    TableBody,
    TableCaption,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import {
    Pagination,
    PaginationContent,
    PaginationEllipsis,
    PaginationItem,
    PaginationNext,
    PaginationPrevious,
} from '@/components/ui/pagination';
import { Skeleton } from '@/components/ui/skeleton';
import BaseTitleBar from '@/components/BaseTitleBar.vue';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import {  salarygrade_delete, salarygrades } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { motion } from 'motion-v';
import {
    BadgePlus,
    Banknote,
    Briefcase,
    FileType,
    PhilippinePeso,
    SearchX,
} from 'lucide-vue-next';
import { computed, onUnmounted, ref, watch } from 'vue';
import { toast } from 'vue-sonner';
import CreateSalaryGradeDialog from './salarygrade/CreateSalaryGradeDialog.vue';
import EditSalaryGradeDialog from './salarygrade/EditSalaryGradeDialog.vue';

// Breadcrumbs
const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Salary Grades', href: salarygrades().url },
];
const getSubTitle = ref('Manage Salary Grades');

interface SalaryGrade {
    id: number;
    uuid: string;
    name: string;
    min_salary: number;
    mid_salary: number;
    max_salary: number;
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
    salarygrades: PaginationData<SalaryGrade>;
    filters?: {
        search?: string;
    };
}>();

const handleDeleteSalaryGrade = (uuid: string) => {
    router.delete(salarygrade_delete({ salarygrade: uuid }).url, {
        onSuccess: () =>
            toast('Salary Grade Deleted', {
                description: 'Record successfully removed.',
            }),
        onError: () =>
            toast('Delete Failed', { description: 'Something went wrong.' }),
    });
};

const formattedSalaryGrades = computed(() => {
    return (
        props.salarygrades?.data?.map((salarygrade) => ({
            id: salarygrade.id,
            uuid: salarygrade.uuid,
            name: salarygrade.name,
            min_salary: salarygrade.min_salary,
            mid_salary: salarygrade.mid_salary,
            max_salary: salarygrade.max_salary,
            raw: salarygrade,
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
            salarygrades().url,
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

const showCreateSalaryGradeDialog = ref(false);
const showEditSalaryGradeDialog = ref(false);
const selectedSalaryGrade = ref<SalaryGrade | undefined>(undefined);

const handleCreateSalaryGrade = () => {
    showCreateSalaryGradeDialog.value = true;
};

const handleEditSalaryGrade = (salarygrade: SalaryGrade) => {
    selectedSalaryGrade.value = salarygrade;
    showEditSalaryGradeDialog.value = true;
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

const formatCurrency = (value: number) => {
    return new Intl.NumberFormat('en-PH').format(value);
};
</script>

<template>
    <Head title="Salary Grades" />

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
                            placeholder="Search salary grades..."
                            :disabled="isLoading"
                        />
                        <Button variant="bridge_digital" @click="handleCreateSalaryGrade">
                            <BadgePlus class="h-4 w-4" />
                            Create Salary Grade
                        </Button>
                    </div>

                    <!-- Empty State -->
                    <div
                        v-if="!isLoading && formattedSalaryGrades.length === 0"
                        class="flex flex-col items-center justify-center rounded-lg border border-dashed p-12 text-center"
                    >
                        <SearchX class="mb-4 h-12 w-12 text-muted-foreground" />
                        <h3 class="mb-2 text-lg font-semibold">
                            No salary grades found
                        </h3>
                        <p class="mb-4 text-sm text-muted-foreground">
                            {{
                                searchQuery
                                    ? `No results for "${searchQuery}". Try a different search term.`
                                    : 'Get started by creating your first salary grade.'
                            }}
                        </p>
                        <Button
                            v-if="!searchQuery"
                            variant="bridge_digital"
                            @click="handleCreateSalaryGrade"
                        >
                            <BadgePlus class="mr-2 h-4 w-4" />
                            Create Salary Grade
                        </Button>
                    </div>

                    <!-- Table -->
                    <div v-if="formattedSalaryGrades.length > 0">
                        <Table>
                            <TableCaption>
                                Showing
                                <span class="font-medium text-black">
                                    {{ props.salarygrades.data.length }}
                                </span>
                                of
                                <span class="font-medium text-black">
                                    {{ props.salarygrades.total }}
                                </span>
                                salary grades
                            </TableCaption>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>
                                        <div class="flex items-center gap-2">
                                            <FileType class="h-4 w-4 text-gray-400" />
                                            Level
                                        </div>
                                    </TableHead>
                                    <TableHead>
                                        <div class="flex items-center gap-2">
                                            <Banknote class="h-4 w-4" />
                                            Salary Range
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
                                            <div class="flex items-center gap-4">
                                                <Skeleton class="h-12 w-[100px]" />
                                                <Skeleton class="h-8 w-[1px]" />
                                                <Skeleton class="h-12 w-[100px]" />
                                            </div>
                                        </TableCell>
                                        <TableCell>
                                            <Skeleton class="h-8 w-8 rounded-full" />
                                        </TableCell>
                                    </TableRow>
                                </template>
                                <template v-else>
                                    <TableRow
                                        v-for="salarygrade in formattedSalaryGrades"
                                        :key="salarygrade.uuid"
                                    >
                                        <TableCell class="font-medium">
                                            {{ salarygrade.name }}
                                        </TableCell>
                                        <TableCell>
                                            <div class="flex items-center gap-4">
                                                <div class="flex flex-col">
                                                    <span
                                                        class="text-[10px] font-bold uppercase tracking-wider text-slate-400"
                                                    >
                                                        Entry
                                                    </span>
                                                    <div
                                                        class="flex items-center gap-1 font-semibold text-slate-700"
                                                    >
                                                        <PhilippinePeso
                                                            class="h-3 w-3 text-slate-400"
                                                        />
                                                        {{
                                                            formatCurrency(
                                                                salarygrade.min_salary,
                                                            )
                                                        }}
                                                    </div>
                                                </div>

                                                <div
                                                    class="h-8 w-[1px] bg-slate-200 shadow-sm"
                                                ></div>

                                                <div class="flex flex-col">
                                                    <span
                                                        class="text-[10px] font-bold uppercase tracking-wider text-slate-400"
                                                    >
                                                        Ceiling
                                                    </span>
                                                    <div
                                                        class="flex items-center gap-1 font-semibold text-slate-700"
                                                    >
                                                        <PhilippinePeso
                                                            class="h-3 w-3 text-slate-400"
                                                        />
                                                        {{
                                                            formatCurrency(
                                                                salarygrade.max_salary,
                                                            )
                                                        }}
                                                    </div>
                                                </div>
                                            </div>
                                        </TableCell>

                                        <TableCell>
                                            <DotDropDownMenuActions
                                                :item="salarygrade"
                                                :showView="true"
                                                :showEdit="true"
                                                @edit="
                                                    handleEditSalaryGrade(
                                                        salarygrade.raw,
                                                    )
                                                "
                                                @delete="
                                                    handleDeleteSalaryGrade(
                                                        salarygrade.uuid,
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
                            v-if="props.salarygrades.last_page > 1"
                            v-slot="{ page }"
                            :items-per-page="props.salarygrades.per_page"
                            :total="props.salarygrades.total"
                            :default-page="props.salarygrades.current_page"
                            class="mt-4"
                        >
                            <PaginationContent v-slot="{ items }">
                                <!-- Previous -->
                                <PaginationPrevious
                                    :disabled="
                                        props.salarygrades.current_page === 1 ||
                                        isLoading
                                    "
                                    @click="
                                        props.salarygrades.prev_page_url &&
                                        !isLoading &&
                                        handlePagination(
                                            props.salarygrades.prev_page_url,
                                        )
                                    "
                                />

                                <!-- Page Numbers -->
                                <template
                                    v-for="item in items"
                                    :key="
                                        item.type === 'page' ? item.value : 'ellipsis'
                                    "
                                >
                                    <PaginationItem
                                        v-if="item.type === 'page'"
                                        :value="item.value"
                                        :is-active="
                                            item.value ===
                                            props.salarygrades.current_page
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
                                        props.salarygrades.current_page ===
                                            props.salarygrades.last_page || isLoading
                                    "
                                    @click="
                                        props.salarygrades.next_page_url &&
                                        !isLoading &&
                                        handlePagination(
                                            props.salarygrades.next_page_url,
                                        )
                                    "
                                />
                            </PaginationContent>
                        </Pagination>
                    </div>

                    <!-- Dialogs would go here -->
                    <CreateSalaryGradeDialog v-model:open="showCreateSalaryGradeDialog" />
                    <EditSalaryGradeDialog
                         v-if="selectedSalaryGrade"
                        v-model:open="showEditSalaryGradeDialog"
                        :salarygrade="selectedSalaryGrade"
                    />
                </div>
            </div>
        </motion.div>
    </AppLayout>
</template>