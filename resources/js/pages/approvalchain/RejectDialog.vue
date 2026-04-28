<script setup lang="ts">
import {
    AlertDialog,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
} from '@/components/ui/alert-dialog';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import {
    FormControl,
    FormField,
    FormItem,
    FormMessage,
} from '@/components/ui/form';
import Spinner from '@/components/ui/spinner/Spinner.vue';
import { Textarea } from '@/components/ui/textarea';
import { reject_leave_request } from '@/routes';
import { router } from '@inertiajs/vue3';
import { toTypedSchema } from '@vee-validate/zod';
import { useForm } from 'vee-validate';
import { computed, ref } from 'vue';
import { toast } from 'vue-sonner';
import * as z from 'zod';

interface FormValues {
    reason: string;
}

const props = defineProps<{
    open: boolean;
    uuid: string | null
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'submitted'): void;
}>();

/**
 * Validation schema with date validation
 */
const formSchema: ReturnType<typeof toTypedSchema> = toTypedSchema(
    z.object({
        reason: z.string(),
    }),
);

const form = useForm({
    validationSchema: formSchema,
});

const spinner = ref(false);
const confirmDialogOpen = ref(false);
const pendingValues = ref<FormValues | null>(null);

const reasonText = computed({
    get: () => form.values.reason,
    set: (value: string) => {
        form.setFieldValue('reason', value);
    },
});

/**
 * Handle form validation
 */
const onSubmit = form.handleSubmit((values) => {
    // Store values and show confirmation dialog
    pendingValues.value = values as FormValues;
    confirmDialogOpen.value = true;
});

/**
 * Submit after confirmation
 */
const submitRequest = () => {
    if (!pendingValues.value || !props.uuid) return;

    // Close confirmation dialog immediately
    confirmDialogOpen.value = false;

    // Show spinner on main form
    spinner.value = true;

    router.post(reject_leave_request({uuid: props.uuid}).url, pendingValues.value, {
        onSuccess: () => {
            emit('update:open', false);
            spinner.value = false;
            toast('Leave Request Rejected', {
                description: 'The leave request was rejected successfully.',
            });
            form.resetForm();
            pendingValues.value = null;
        },
        onError: (errors) => {
            console.log(errors);
            spinner.value = false;
        },
    });

    console.log(pendingValues.value);
};

/**
 * Close main dialog without validation
 */
const closeDialog = () => {
    emit('update:open', false);
    form.resetForm();
};
</script>

<template>
    <!-- MAIN CREATE DIALOG -->
    <Dialog v-model:open="props.open">
        <DialogContent class="max-w-lg">
            <DialogHeader>
                <DialogTitle>Rejection Reason</DialogTitle>
            </DialogHeader>

            <form class="space-y-6" @submit="onSubmit">
                <FormField name="reason" v-slot="{ field }">
                    <FormItem>
                        <FormControl>
                            <Textarea
                                v-model="reasonText"
                                placeholder="Enter reason for rejection"
                                class="w-full"
                            />
                        </FormControl>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <div class="flex justify-end gap-3 pt-4">
                    <Button
                        type="button"
                        variant="outline"
                        @click="closeDialog"
                        :disabled="spinner"
                    >
                        Cancel
                    </Button>
                    <Button
                        type="submit"
                        variant="bridge_digital"
                        :disabled="spinner"
                    >
                        <Spinner v-if="spinner" class="mr-2" />
                        {{ spinner ? 'Submitting...' : 'Submit' }}
                    </Button>
                </div>
            </form>
        </DialogContent>
    </Dialog>

    <!-- CONFIRMATION DIALOG -->
    <AlertDialog v-model:open="confirmDialogOpen">
        <AlertDialogContent>
            <AlertDialogHeader>
                <AlertDialogTitle>Confirm Rejection</AlertDialogTitle>
                <!-- <AlertDialogDescription>
                    Once submitted, this leave request cannot be edited. Do you
                    want to proceed?
                </AlertDialogDescription> -->
            </AlertDialogHeader>
            <AlertDialogFooter>
                <AlertDialogCancel>Cancel</AlertDialogCancel>
                <Button @click="submitRequest" variant="bridge_digital">
                    Confirm
                </Button>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>
