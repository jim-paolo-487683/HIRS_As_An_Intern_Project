<script setup lang="ts">
import Badge from '@/components/ui/badge/Badge.vue';
import Button from '@/components/ui/button/Button.vue';
import {
    Pagination,
    PaginationContent,
    PaginationEllipsis,
    PaginationItem,
    PaginationNext,
    PaginationPrevious,
} from '@/components/ui/pagination';
import PublicLayout from '@/layouts/public/PublicLayout.vue';
import { router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import CreateApplicationDialogForm from './career/CreateApplicationDialogForm.vue';

interface Department {
    department_name: string;
    department_code: string;
}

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

interface Paginated<T> {
    data: T[];
    current_page: number;
    last_page: number;
    total: number;
    per_page: number;
}

const props = defineProps<{
    jobposts: Paginated<JobPosting>;
    departments?: Department[];
}>();

const search = ref('');

const filteredJobs = computed(() => {
    if (!props.jobposts?.data) return [];
    return props.jobposts.data.filter((job) =>
        job.position.position_name
            .toLowerCase()
            .includes(search.value.toLowerCase()),
    );
});

/* Optional: Color mapping for cleaner Badge updates */
const departmentBadge = (name: string) => {
    const map: Record<string, string> = {
        'INFO TECH': 'bg-slate-200 text-slate-800',
        ACCOUNTING: 'bg-blue-200 text-blue-800',
        ENGINEERING: 'bg-yellow-200 text-yellow-800',
    };
    return map[name] || 'bg-gray-200 text-gray-800';
};

const selectedPositionId = ref<string | null>(null);
const showApplicationDialog = ref(false);

const handleAddClick = (uuid: string) => {
    showApplicationDialog.value = true;
    selectedPositionId.value = uuid;
    console.log(selectedPositionId.value);
};
</script>

<template>
    <PublicLayout
        title="Join Our Team"
        description="We’re looking for passionate and talented individuals to grow with us."
    >
        <!-- Search Bar -->
        <div class="mx-auto mb-10 max-w-xl">
            <div
                class="flex items-center gap-3 rounded-xl border border-muted bg-background px-4 py-3 shadow-sm"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-5 w-5 text-muted-foreground"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z"
                    />
                </svg>

                <input
                    v-model="search"
                    placeholder="Search positions..."
                    class="w-full bg-transparent text-sm text-foreground placeholder:text-muted-foreground focus:outline-none"
                />
            </div>
        </div>

        <div class="mx-auto max-w-4xl px-4 pb-16">
            <!-- Job Cards -->
            <div v-if="filteredJobs.length" class="space-y-6">
                <div
                    v-for="job in filteredJobs"
                    :key="job.id"
                    class="rounded-2xl border border-border bg-card shadow-sm transition hover:shadow-md"
                >
                    <!-- Header -->
                    <div class="flex items-start justify-between px-6 py-5">
                        <div>
                            <h2 class="text-xl font-semibold sm:text-2xl">
                                {{ job.position.position_name }}
                            </h2>

                            <Badge
                                :class="
                                    departmentBadge(
                                        job.position.department.department_name,
                                    )
                                "
                            >
                                {{ job.position.department.department_name }}
                            </Badge>
                        </div>

                        <Badge
                            :class="{
                                'bg-green-200 text-green-800':
                                    job.status === 'Open',
                                'bg-red-200 text-red-800':
                                    job.status === 'Closed',
                                'bg-yellow-200 text-yellow-800':
                                    job.status === 'Pending',
                            }"
                        >
                            {{ job.status }}
                        </Badge>
                    </div>

                    <!-- Body -->
                    <div class="space-y-6 px-6 pb-6">
                        <div>
                            <h3
                                class="text-sm font-semibold text-muted-foreground"
                            >
                                Description
                            </h3>
                            <p
                                class="mt-1 text-sm leading-relaxed text-foreground"
                            >
                                {{ job.description }}
                            </p>
                        </div>

                        <div
                            class="grid grid-cols-1 gap-6 text-sm sm:grid-cols-3"
                        >
                            <div>
                                <p class="text-muted-foreground">
                                    Employment Type
                                </p>
                                <p class="font-medium">
                                    {{ job.employment_type }}
                                </p>
                            </div>

                            <div>
                                <p class="text-muted-foreground">
                                    Experience Required
                                </p>
                                <p class="font-medium">
                                    {{ job.experience_required }} years
                                </p>
                            </div>

                            <div>
                                <p class="text-muted-foreground">
                                    Salary Range
                                </p>
                                <p class="font-medium">
                                    ₱{{ job.salary_range }}K per month
                                </p>
                            </div>
                        </div>

                        <div>
                            <Button
                                variant="outline"
                                class="flex items-center gap-2 bg-gradient-to-r from-[#349083] to-[#e3ea4e] text-white"
                                @click="handleAddClick(job.uuid.toString())"
                            >
                                Apply Now
                            </Button>
                            <!-- <Link :href="career_apply({ job: job.id }).url">
                                <button
                                    class="rounded-xl bg-gradient-to-r from-[#349083] to-[#e3ea4e] px-6 py-2.5 text-sm font-semibold text-white shadow transition hover:shadow-md"
                                >
                                    Apply Now
                                </button>
                            </Link> -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- No Jobs -->
            <div v-else class="py-16 text-center text-sm text-muted-foreground">
                No job posts found.
            </div>
        </div>

        <!-- Pagination -->
        <div v-if="props.jobposts.total > 0" class="flex justify-center pb-10">
            <Pagination
                :items-per-page="props.jobposts.per_page"
                :total="props.jobposts.total"
                :default-page="props.jobposts.current_page"
            >
                <PaginationContent v-slot="{ items }">
                    <PaginationPrevious
                        :disabled="props.jobposts.current_page === 1"
                        @click="router.get(props.jobposts.prev_page_url)"
                    />

                    <template v-for="item in items" :key="item.value">
                        <PaginationItem
                            v-if="item.type === 'page'"
                            :value="item.value"
                            :is-active="
                                item.value === props.jobposts.current_page
                            "
                            @click="router.get(`?page=${item.value}`)"
                        >
                            {{ item.value }}
                        </PaginationItem>
                    </template>

                    <PaginationEllipsis />

                    <PaginationNext
                        :disabled="
                            props.jobposts.current_page ===
                            props.jobposts.last_page
                        "
                        @click="router.get(props.jobposts.next_page_url)"
                    />
                </PaginationContent>
            </Pagination>
        </div>

        <CreateApplicationDialogForm
            v-model:open="showApplicationDialog"
            :positionId="selectedPositionId"
        />
    </PublicLayout>
</template>
