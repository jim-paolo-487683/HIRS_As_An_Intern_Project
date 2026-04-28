<script setup lang="ts">
import {
    AlertDialog,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
} from '@/components/ui/alert-dialog';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import Spinner from '@/components/ui/spinner/Spinner.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { ref } from 'vue';

interface Applicant {
    uuid: string;
    first_name: string;
    middle_name?: string | null;
    last_name: string;
    email: string;
    contact_number: string;
    gender?: string | null;
    address?: string | null;
    resume_path?: string | null;
    cover_letter_path?: string | null;
    status: 'Pending' | 'Accepted' | 'Rejected';
    created_at: string;
}

const props = defineProps<{
    applicant: Applicant;
}>();

const spinner = ref(false);
const dialogOpen = ref(false);
const actionType = ref<'approve' | 'reject' | null>(null);

const openDialog = (type: 'approve' | 'reject') => {
    actionType.value = type;
    dialogOpen.value = true;
};

const handleAction = () => {
    if (!actionType.value) return;

    spinner.value = true;
    const endpoint = `/applicants/${props.applicant.uuid}/${actionType.value}`;

    router.post(
        endpoint,
        {},
        {
            onFinish: () => {
                spinner.value = false;
                dialogOpen.value = false;
            },
        },
    );
};

const actionText = () =>
    actionType.value === 'approve' ? 'Approve' : 'Reject';
const actionColor = () =>
    actionType.value === 'approve'
        ? 'bg-green-600 hover:bg-green-700'
        : 'bg-red-600 hover:bg-red-700';

const statusClasses = (status: string) => {
    switch (status) {
        case 'Accepted':
            return 'bg-green-100 text-green-800';
        case 'Rejected':
            return 'bg-red-100 text-red-800';
        case 'Pending':
            return 'bg-yellow-100 text-yellow-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
};

// Helper to get initials
const getInitials = (first: string, last: string) => {
    return `${first?.[0] || ''}${last?.[0] || ''}`.toUpperCase();
};

const goBack = () => router.get('/approvalrequests');
</script>

<template>
    <AppLayout>
        <div class="mt-12 space-y-6 px-6 md:px-12">
            <!-- Back Button -->
            <Button
                variant="outline"
                class="flex items-center gap-2"
                @click="goBack"
            >
                <ArrowLeft class="h-4 w-4" /> Back to Applicants
            </Button>

            <!-- Applicant Card -->
            <Card class="p-6">
                <CardHeader class="flex flex-row items-center justify-between">
                    <div class="flex items-center gap-4">
                        <!-- Avatar -->
                        <div
                            class="flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-r from-[#349083] to-[#e3ea4e] text-lg font-bold text-white"
                        >
                            {{
                                getInitials(
                                    applicant.first_name,
                                    applicant.last_name,
                                )
                            }}
                        </div>
                        <CardTitle class="text-lg md:text-xl">
                            {{ applicant.first_name }}
                            {{ applicant.middle_name ?? '' }}
                            {{ applicant.last_name }}
                        </CardTitle>
                    </div>
                    <Badge :class="statusClasses(applicant.status)">
                        {{ applicant.status.toUpperCase() }}
                    </Badge>
                </CardHeader>

                <CardContent class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <p class="text-sm text-muted-foreground">Email</p>
                        <p class="font-medium">{{ applicant.email }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-muted-foreground">
                            Contact Number
                        </p>
                        <p class="font-medium">
                            {{ applicant.contact_number }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-muted-foreground">Gender</p>
                        <p class="font-medium">{{ applicant.gender ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-muted-foreground">Address</p>
                        <p class="font-medium">
                            {{ applicant.address ?? '—' }}
                        </p>
                    </div>

                    <!-- Attachments -->
                    <div class="col-span-1 md:col-span-2">
                        <p class="text-sm text-muted-foreground">Attachments</p>
                        <div class="mt-1 flex flex-wrap gap-3">
                            <Button
                                v-if="applicant.resume_path"
                                variant="outline"
                                as="a"
                                :href="`/storage/resumes/${applicant.resume_path}`"
                                target="_blank"
                            >
                                View Resume
                            </Button>
                            <Button
                                v-if="applicant.cover_letter_path"
                                variant="outline"
                                as="a"
                                :href="`/storage/cover_letters/${applicant.cover_letter_path}`"
                                target="_blank"
                            >
                                View Cover Letter
                            </Button>
                            <span
                                v-if="
                                    !applicant.resume_path &&
                                    !applicant.cover_letter_path
                                "
                                class="text-muted-foreground"
                            >
                                No attachments provided
                            </span>
                        </div>
                    </div>
                </CardContent>

                <!-- Action Buttons -->
                <div class="mt-6 flex justify-end gap-3">
                    <Button
                        v-if="applicant.status === 'Pending'"
                        variant="destructive"
                        @click="openDialog('reject')"
                    >
                        Reject
                    </Button>
                    <Button
                        v-if="applicant.status === 'Pending'"
                        class="bg-green-600 hover:bg-green-700"
                        @click="openDialog('approve')"
                    >
                        Accept
                    </Button>
                </div>
            </Card>
        </div>

        <!-- Confirm AlertDialog -->
        <AlertDialog v-model:open="dialogOpen">
            <AlertDialogContent class="max-w-sm rounded-lg border shadow-xl">
                <AlertDialogHeader>
                    <AlertDialogTitle class="text-lg font-semibold"
                        >{{ actionText() }} Applicant</AlertDialogTitle
                    >
                    <AlertDialogDescription class="mt-1 text-gray-600">
                        Are you sure you want to
                        {{ actionText().toLowerCase() }} this applicant? This
                        action cannot be undone.
                    </AlertDialogDescription>
                </AlertDialogHeader>

                <AlertDialogFooter class="mt-4 justify-end gap-2">
                    <AlertDialogCancel
                        class="rounded-md border px-4 py-2 transition hover:bg-gray-50"
                    >
                        Cancel
                    </AlertDialogCancel>
                    <Button
                        class="rounded-md px-4 py-2 text-white transition"
                        :class="actionColor()"
                        @click="handleAction"
                    >
                        <Spinner v-if="spinner" class="mr-2" />
                        {{ actionText() }}
                    </Button>
                </AlertDialogFooter>
            </AlertDialogContent>
        </AlertDialog>
    </AppLayout>
</template>
