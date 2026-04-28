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
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import Spinner from '@/components/ui/spinner/Spinner.vue';
import {
    ArchiveIcon,
    CheckCircle2,
    FilePlus2,
    MoreHorizontal,
    Pencil,
    View,
    XCircle,
} from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps({
    item: { type: Object, required: true },
    showView: { type: Boolean, default: false }, // optional
    showEdit: { type: Boolean, default: false }, // optional
    showClear: { type: Boolean, default: false }, // optional
    showArchive: { type: Boolean, default: false }, // optional
    showDeleteApprovalChain: { type: Boolean, default: false }, // optional
    showDeleteLeaveRequest: { type: Boolean, default: false},
    showDelete: { type: Boolean, default: false }, // optional
    showSchedule: { type: Boolean, default: false }, // optional
    showApprove: { type: Boolean, default: false },
    showReject: { type: Boolean, default: false },
});

const emit = defineEmits([
    'delete',
    'archive',
    'edit',
    'clear',
    'view',
    'onboarding',
    'schedule',
    'delete_approval_chain',
    'delete_leave_request'

]);

const showArchivedDialog = ref(false);
const showDeleteApprovalChainDialog = ref(false);
const showDeleteLeaveRequestDialog = ref(false);
const showDeleteDialog = ref(false);

const openArchiveDialog = () => {
    showArchivedDialog.value = true;
};

const openDeleteDialog = () => {
    showDeleteDialog.value = true;
};

const handleSchedule = () => {
    emit('schedule', props.item);
};

const handleView = () => {
    emit('view', props.item);
};
// Functions to emit events
const handleEdit = () => {
    emit('edit', props.item);
};
const handleClear = () => {
    emit('clear', props.item);
};

const handleArchive = () => {
    emit('archive', props.item);
    spinner.value = true;
};

const openDeleteApprovalChainDialog = () => {
    showDeleteApprovalChainDialog.value = true;
}

const openDeleteLeaveRequestDialog = () => {
    showDeleteLeaveRequestDialog.value = true;
}

const handleDeleteApprovalChain = () => {
    emit('delete_approval_chain', props.item);
    spinner.value = true;
};

const handleDeleteLeaveRequest = () => {
    emit('delete_leave_request', props.item);
    spinner.value = true;
}

const handleDelete = () => {
    emit('delete', props.item);
    spinner.value = true;
};



const spinner = ref(false);
</script>

<template>
    <DropdownMenu>
        <DropdownMenuTrigger as-child>
            <Button
                variant="ghost"
                class="h-10 w-10 rounded-full p-0 transition hover:bg-gray-100"
                aria-label="Actions"
            >
                <MoreHorizontal class="h-8 w-8 text-gray-600" />
            </Button>
        </DropdownMenuTrigger>

        <DropdownMenuContent
            align="end"
            class="min-w-[160px] rounded-md border bg-white p-1 shadow-lg"
        >
            <DropdownMenuItem
                v-if="showView"
                class="cursor-pointer rounded-md px-2 py-1 transition hover:bg-gray-100"
                @click="handleView"
            >
                <div class="flex items-center gap-2">
                    <View class="h-4 w-4" />
                    <span>View Details</span>
                </div>
            </DropdownMenuItem>

            <DropdownMenuSeparator v-if="showView && showEdit" />
            <!-- Edit -->
            <DropdownMenuItem
                v-if="showEdit"
                class="cursor-pointer rounded-md px-2 py-1 transition hover:bg-gray-100"
                @click="handleEdit"
            >
                <div class="flex items-center gap-2">
                    <Pencil class="h-4 w-4" />
                    <span>Edit</span>
                </div>
            </DropdownMenuItem>

            <DropdownMenuSeparator
                v-if="(showEdit && showClear) || (showView && showClear)"
            />
            <!-- Edit -->
            <DropdownMenuItem
                v-if="showClear"
                class="cursor-pointer rounded-md px-2 py-1 transition hover:bg-gray-100"
                @click="handleClear"
            >
                <div class="flex items-center gap-2">
                    <Pencil class="h-4 w-4" />
                    <span>Clear Asset</span>
                </div>
            </DropdownMenuItem>

            <DropdownMenuSeparator
                v-if="(showEdit && showArchive) || (showView && showArchive)"
            />

            <DropdownMenuItem
                v-if="showArchive"
                class="cursor-pointer rounded-md px-2 py-1 text-red-600 transition hover:bg-red-300"
                @click="openArchiveDialog"
            >
                <div class="flex items-center gap-2">
                    <ArchiveIcon class="h-4 w-4 text-red-600" />
                    <span>Archive</span>
                </div>
            </DropdownMenuItem>

            <DropdownMenuSeparator
                v-if="(showArchive && showDelete) || (showEdit && showDelete)"
            />

            <DropdownMenuItem
                v-if="showDeleteApprovalChain"
                class="cursor-pointer rounded-md px-2 py-1 text-red-600 transition hover:bg-red-300"
                @click="openDeleteApprovalChainDialog"
            >
                <div class="flex items-center gap-2">
                    <ArchiveIcon class="h-4 w-4 text-red-600" />
                    <span>Delete</span>
                </div>
            </DropdownMenuItem>

            <DropdownMenuSeparator
                v-if="(showDeleteApprovalChain && showDelete) || (showEdit && showDelete)"
            />

            <DropdownMenuItem
                v-if="showDeleteLeaveRequest"
                class="cursor-pointer rounded-md px-2 py-1 text-red-600 transition hover:bg-red-300"
                @click="openDeleteLeaveRequestDialog"
            >
                <div class="flex items-center gap-2">
                    <ArchiveIcon class="h-4 w-4 text-red-600" />
                    <span>Delete</span>
                </div>
            </DropdownMenuItem>

            <DropdownMenuSeparator
                v-if="(showDeleteLeaveRequest && showDelete) || (showEdit && showDelete)"
            />

            <!-- Delete -->
            <DropdownMenuItem
                v-if="showDelete"
                class="cursor-pointer rounded-md px-2 py-1 text-red-600 transition hover:bg-red-300"
                @click="openDeleteDialog"
            >
                <div class="flex items-center gap-2">
                    <ArchiveIcon class="h-4 w-4 text-red-600" />
                    <span>Delete</span>
                </div>
            </DropdownMenuItem>

            <DropdownMenuItem
                v-if="showSchedule"
                class="cursor-pointer rounded-md px-2 py-1 transition hover:bg-gray-100"
                @click="handleSchedule"
            >
                <div class="flex items-center gap-2">
                    <FilePlus2 class="h-4 w-4" />
                    <span>Set Schedule</span>
                </div>
            </DropdownMenuItem>
            <DropdownMenuSeparator v-if="showSchedule" />

          
        </DropdownMenuContent>
    </DropdownMenu>

    <!-- Confirm Archive Dialog -->
    <AlertDialog v-model:open="showArchivedDialog">
        <AlertDialogContent class="max-w-sm rounded-lg border shadow-xl">
            <AlertDialogHeader>
                <AlertDialogTitle class="text-lg font-semibold">
                    Archive {{ item?.first_name }} {{ item?.last_name }}?
                </AlertDialogTitle>
                <AlertDialogDescription class="mt-1 text-gray-600">
                    This action cannot be undone. This will permanently
                    <span class="font-medium text-gray-900">archive</span>
                    this record.
                </AlertDialogDescription>
            </AlertDialogHeader>

            <AlertDialogFooter class="mt-4 justify-end gap-2">
                <AlertDialogCancel
                    class="rounded-md border px-4 py-2 transition hover:bg-gray-50"
                >
                    Cancel
                </AlertDialogCancel>
                <Button variant="default" @click="handleArchive">
                    <Spinner v-if="spinner" />

                    Confirm Archive
                </Button>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>

    <!-- Confirm Delete Approval Chain Dialog -->
    <AlertDialog v-model:open="showDeleteApprovalChainDialog">
        <AlertDialogContent class="max-w-sm rounded-lg border shadow-xl">
            <AlertDialogHeader>
                <AlertDialogTitle class="text-lg font-semibold">
                    Delete Approval Chain on {{ item?.feature}} in {{ item.unit.name }} 
                    <span class="text-xs text-gray-500">
                                    ({{ item.unit.type }})
                                </span>?
                </AlertDialogTitle>
                <AlertDialogDescription class="mt-1 text-gray-600">
                    Deleting this approval chain will also delete all the requests that utilize it.
                </AlertDialogDescription>
            </AlertDialogHeader>

            <AlertDialogFooter class="mt-4 justify-end gap-2">
                <AlertDialogCancel
                    class="rounded-md border px-4 py-2 transition hover:bg-gray-50"
                >
                    Cancel
                </AlertDialogCancel>
                <Button variant="default" @click="handleDeleteApprovalChain">
                    <Spinner v-if="spinner" />

                    Confirm Delete
                </Button>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>

    <!-- Confirm Delete Approval Chain Dialog -->
    <AlertDialog v-model:open="showDeleteLeaveRequestDialog">
        <AlertDialogContent class="max-w-sm rounded-lg border shadow-xl">
            <AlertDialogHeader>
                <AlertDialogTitle class="text-lg font-semibold">
                    Delete {{ item?.type_of_leave_name}}
                </AlertDialogTitle>
                <AlertDialogDescription class="mt-1 text-gray-600">
                    This action cannot be undone. This will permanently delete
                </AlertDialogDescription>
            </AlertDialogHeader>

            <AlertDialogFooter class="mt-4 justify-end gap-2">
                <AlertDialogCancel
                    class="rounded-md border px-4 py-2 transition hover:bg-gray-50"
                >
                    Cancel
                </AlertDialogCancel>
                <Button variant="default" @click="handleDeleteLeaveRequest">
                    <Spinner v-if="spinner" />

                    Confirm Delete
                </Button>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>

    <AlertDialog v-model:open="showDeleteDialog">
        <AlertDialogContent class="max-w-sm rounded-lg border shadow-xl">
            <AlertDialogHeader>
                <AlertDialogTitle class="text-lg font-semibold">
                    Delete {{ item?.name }}?
                </AlertDialogTitle>
                <AlertDialogDescription class="mt-1 text-gray-600">
                    This action cannot be undone. This will permanently delete
                </AlertDialogDescription>
            </AlertDialogHeader>

            <AlertDialogFooter class="mt-4 justify-end gap-2">
                <AlertDialogCancel
                    class="rounded-md border px-4 py-2 transition hover:bg-gray-50"
                >
                    Cancel
                </AlertDialogCancel>
                <Button variant="destructive" @click="handleDelete">
                    <Spinner v-if="spinner" />

                    Confirm Delete
                </Button>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>
