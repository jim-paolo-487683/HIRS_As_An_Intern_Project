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
    AlertTriangle,
    BadgePlus,
    Eye,
    MoreVertical,
    SquarePen,
    Trash,
} from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps<{
    item: any;
    showCreate?: boolean;
}>();

const emit = defineEmits<{
    (e: 'create', item: any): void;
    (e: 'view', item: any): void; // New specific event
    (e: 'edit', item: any): void;
    (e: 'delete', uuid: string): void;
}>();

const isDeleteDialogOpen = ref(false);
const isDeleting = ref(false);

const confirmDelete = () => {
    isDeleting.value = true;
    emit('delete', props.item.uuid);
    // Note: Parent handles closing via Inertia visit or manual state reset
};
</script>

<template>
    <DropdownMenu>
        <DropdownMenuTrigger as-child>
            <Button
                variant="ghost"
                class="h-8 w-8 rounded-full p-0 transition-all hover:bg-slate-200/50 focus-visible:ring-0"
            >
                <MoreVertical
                    class="h-5 w-5 text-slate-500 transition-colors group-hover:text-slate-700"
                />
            </Button>
        </DropdownMenuTrigger>

        <DropdownMenuContent align="end" class="w-52 p-1">
            <template v-if="showCreate">
                <DropdownMenuItem
                    class="cursor-pointer gap-2"
                    @click="emit('create', item)"
                >
                    <BadgePlus class="h-4 w-4" />
                    <span>Create Unit</span>
                </DropdownMenuItem>
                <DropdownMenuSeparator />
            </template>

            <DropdownMenuItem
                class="cursor-pointer gap-2"
                @click="emit('view', item)"
            >
                <Eye class="h-4 w-4 text-slate-500" />
                <span>View Unit Details</span>
            </DropdownMenuItem>

            <template v-if="!item.isOrganization">
                <DropdownMenuSeparator />

                <DropdownMenuItem
                    class="cursor-pointer gap-2"
                    @click="emit('edit', item)"
                >
                    <SquarePen class="h-4 w-4 text-slate-500" />
                    <span>Edit Unit Details</span>
                </DropdownMenuItem>

                <DropdownMenuSeparator />

                <DropdownMenuItem
                    class="cursor-pointer gap-2 text-red-600 focus:bg-red-50 focus:text-red-600"
                    @click="isDeleteDialogOpen = true"
                >
                    <Trash class="h-4 w-4" />
                    <span>Delete Unit</span>
                </DropdownMenuItem>
            </template>
        </DropdownMenuContent>
    </DropdownMenu>

    <AlertDialog v-model:open="isDeleteDialogOpen">
        <AlertDialogContent class="max-w-[400px]">
            <AlertDialogHeader>
                <div
                    class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-red-100"
                >
                    <AlertTriangle class="h-6 w-6 text-red-600" />
                </div>
                <AlertDialogTitle>Delete Unit?</AlertDialogTitle>
                <AlertDialogDescription>
                    Are you sure you want to delete
                    <span class="font-bold text-slate-900">{{
                        item.label
                    }}</span
                    >? This will remove all nested sub-units and associated
                    positions.
                </AlertDialogDescription>
            </AlertDialogHeader>

            <AlertDialogFooter>
                <AlertDialogCancel :disabled="isDeleting"
                    >Cancel</AlertDialogCancel
                >
                <Button
                    variant="destructive"
                    :disabled="isDeleting"
                    @click="confirmDelete"
                >
                    <Spinner v-if="isDeleting" class="mr-2 h-4 w-4" />
                    {{ isDeleting ? 'Deleting...' : 'Confirm Delete' }}
                </Button>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>
