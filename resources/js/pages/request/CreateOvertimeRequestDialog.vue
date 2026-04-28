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
    Dialog,
    DialogContent,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import {
    FormControl,
    FormField,
    FormItem,
    FormLabel,
    FormMessage,
} from '@/components/ui/form';
import { Input } from '@/components/ui/input';
import Spinner from '@/components/ui/spinner/Spinner.vue';
import { Textarea } from '@/components/ui/textarea';
import { router } from '@inertiajs/vue3';
import { toTypedSchema } from '@vee-validate/zod';
import { useForm } from 'vee-validate';
import { ref } from 'vue';
import { toast } from 'vue-sonner';
import * as z from 'zod';

const props = defineProps<{
    open: boolean;
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'submitted'): void;
}>();

/**
 * Validation schema with proper time comparison
 */
const formSchema = toTypedSchema(
    z
        .object({
            ot_date: z.string().min(1, 'Date is required'),
            time_from: z.string().min(1, 'Start time is required'),
            time_to: z.string().min(1, 'End time is required'),
            reason: z.string().optional(),
        })
        .refine(
            (data) => {
                if (data.ot_date && data.time_from && data.time_to) {
                    // Combine date with time for proper comparison
                    const dateFrom = new Date(`${data.ot_date}T${data.time_from}`);
                    const dateTo = new Date(`${data.ot_date}T${data.time_to}`);
                    return dateTo > dateFrom;
                }
                return true;
            },
            {
                message: 'End time must be after start time',
                path: ['time_to'],
            },
        ),
);

const form = useForm({
    validationSchema: formSchema,
});

const spinner = ref(false);
const confirmDialogOpen = ref(false);
const pendingValues = ref<any>(null);

/**
 * Handle form validation
 */
const onSubmit = form.handleSubmit((values) => {
    // Store values and show confirmation dialog
    pendingValues.value = values;
    confirmDialogOpen.value = true;
});

/**
 * Submit after confirmation
 */
const submitRequest = () => {
    if (!pendingValues.value) return;

    // Close confirmation dialog immediately
    confirmDialogOpen.value = false;

    // Show spinner on main form
    spinner.value = true;

    router.post('/myrequests/overtime', pendingValues.value, {
        onSuccess: () => {
            emit('update:open', false);
            spinner.value = false;
            toast('Overtime Request Created', {
                description: 'The overtime request was added successfully.',
            });
            form.resetForm();
            pendingValues.value = null;
        },
        onError: (errors) => {
            console.log(errors);
            spinner.value = false;
        },
    });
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
                <DialogTitle>Create Overtime Request</DialogTitle>
            </DialogHeader>

            <form class="space-y-6" @submit="onSubmit">
                <FormField name="ot_date" v-slot="{ field }">
                    <FormItem>
                        <FormLabel>Date</FormLabel>
                        <FormControl>
                            <Input v-bind="field" type="date" class="w-full" />
                        </FormControl>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <FormField name="time_from" v-slot="{ field }">
                    <FormItem>
                        <FormLabel>Time From</FormLabel>
                        <FormControl>
                            <Input v-bind="field" type="time" class="w-full" />
                        </FormControl>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <FormField name="time_to" v-slot="{ field }">
                    <FormItem>
                        <FormLabel>Time To</FormLabel>
                        <FormControl>
                            <Input v-bind="field" type="time" class="w-full" />
                        </FormControl>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <FormField name="reason" v-slot="{ field }">
                    <FormItem>
                        <FormLabel>Reason (Optional)</FormLabel>
                        <FormControl>
                            <Textarea
                                v-bind="field"
                                placeholder="Enter reason for overtime"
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
                        class="bg-gradient-to-r from-[#349083] to-[#e3ea4e] text-white"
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
                <AlertDialogTitle>Confirm Submission</AlertDialogTitle>
                <AlertDialogDescription>
                    Once submitted, this overtime request cannot be edited. Do you want to proceed?
                </AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter>
                <AlertDialogCancel>Cancel</AlertDialogCancel>
                <Button
                    @click="submitRequest"
                    class="bg-gradient-to-r from-[#349083] to-[#e3ea4e] text-white"
                >
                    Confirm & Submit
                </Button>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>