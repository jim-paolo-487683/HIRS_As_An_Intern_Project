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
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import Spinner from '@/components/ui/spinner/Spinner.vue';
import { Textarea } from '@/components/ui/textarea';
import { router } from '@inertiajs/vue3';
import { toTypedSchema } from '@vee-validate/zod';
import { useForm } from 'vee-validate';
import { computed, ref } from 'vue';
import { toast } from 'vue-sonner';
import * as z from 'zod';
import { leave_request_store } from '@/routes';

interface TypeOfLeave {
    id: number;
    uuid: string;
    name: string;
    description: string;
    tag: string;
    number_of_day_allowed: number;
}

interface EmployeePosition {
    id: number;
    uuid: string;
    unit_id: string;
    name: string;
};

interface FormValues {
    leave_type_uuid: string;
    employee_position_uuid: string;
    date_from: string;
    date_to: string;
    reason?: string;
}

const props = defineProps<{
    open: boolean;
    type_of_leave: TypeOfLeave[];
    employee_positions: EmployeePosition[];
}>();

console.log(props.employee_positions);

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'submitted'): void;
}>();

/**
 * Validation schema with date validation
 */
const formSchema: ReturnType<typeof toTypedSchema> = toTypedSchema(
    z
        .object({
            leave_type_uuid: z.string().min(1, 'Leave type is required'),
            employee_position_uuid: z.string().min(1, 'Position required'),
            date_from: z.string().min(1, 'Start date is required'),
            date_to: z.string().min(1, 'End date is required'),
            reason: z.string().optional().nullable().default(null),
        })
        .refine(
            (data) => {
                if (!data.date_from || !data.date_to) return true;
                return new Date(data.date_to) >= new Date(data.date_from);
            },
            {
                message: 'End date must be after start date',
                path: ['date_to'],
            },
        )
        .refine(
            (data) => {
                if (!data.date_from || !data.date_to || !selected_type.value) {
                    return true;
                }

                const maxDays: number = selected_type.value.number_of_day_allowed;

                const from = new Date(data.date_from);
                const to = new Date(data.date_to);

                const days =
                    Math.floor((to.getTime() - from.getTime()) / 86400000) + 1;

                return days <= maxDays;
            },
            {
                message: 'Selected date range exceeds allowed leave days',
                path: ['date_to'],
            },
        ),
);

const form = useForm({
    validationSchema: formSchema,
});

const spinner = ref(false);
const confirmDialogOpen = ref(false);
const pendingValues = ref<FormValues | null>(null);

const leaveType = computed<string | null>({
    get: (): string | null => form.values.leave_type_uuid,
    set: (value) => {
        form.setFieldValue('leave_type_uuid', value);
    },
});

const selected_type = computed<TypeOfLeave | null>((): TypeOfLeave | null => {
    return (
        props.type_of_leave.find(
            (leave) => leave.uuid === leaveType.value
        ) || null
    );
});

const position = computed<string | null>({
    get: (): string | null => form.values.employee_position_uuid,
    set: (value) => {
        form.setFieldValue('employee_position_uuid', value);
    },
});

const fromDate = computed({
    get: () => form.values.date_from,
    set: (value: string) => {
        form.setFieldValue('date_from', value);
    },
});

const toDate = computed({
    get: () => form.values.date_to,
    set: (value: string) => {
        form.setFieldValue('date_to', value);
    },
});

const reasonText = computed({
    get: () => form.values.reason,
    set: (value: string) => {
        form.setFieldValue('reason', value);
    },
});

// Limit the To date automatically
const maxToDate = computed(() => {
    if (!form.values.date_from || !selected_type.value) return undefined;

    const maxDays: number = selected_type.value.number_of_day_allowed;
    const from = new Date(form.values.date_from);

    const maxDate = new Date(from);
    maxDate.setDate(from.getDate() + maxDays - 1);

    return maxDate.toISOString().split('T')[0];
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
    if (!pendingValues.value) return;

    // Close confirmation dialog immediately
    confirmDialogOpen.value = false;

    // Show spinner on main form
    spinner.value = true;

    router.post(leave_request_store.url(), pendingValues.value, {
        onSuccess: () => {
            emit('update:open', false);
            spinner.value = false;
            toast('Leave Request Created', {
                description: 'The leave request was added successfully.',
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
                <DialogTitle>Create Leave Request</DialogTitle>
            </DialogHeader>

            <form class="space-y-6" @submit="onSubmit">
                <FormField v-slot="{ field }" name="leave_type_uuid">
                    <FormItem>
                        <FormLabel>Leave Type</FormLabel>
                        <Select
                            v-model="leaveType"
                        >
                            <FormControl>
                                <SelectTrigger class="w-full">
                                    <SelectValue
                                        placeholder="Select a Leave Type"
                                    />
                                </SelectTrigger>
                            </FormControl>

                            <SelectContent>
                                <SelectGroup>
                                    <SelectItem
                                        v-for="leave in type_of_leave"
                                        :key="leave.id"
                                        :value="leave.uuid"
                                    >
                                        <span class="font-medium">{{
                                            leave.name
                                        }}</span>
                                        <span class="ml-2 text-sm opacity-70">
                                            ({{ leave.number_of_day_allowed }}
                                            days)
                                        </span>
                                    </SelectItem>
                                </SelectGroup>
                            </SelectContent>
                        </Select>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <FormField v-slot="{ field }" name="position">
                    <FormItem>
                        <FormLabel>Position</FormLabel>
                        <Select
                            v-model="position"
                        >
                            <FormControl>
                                <SelectTrigger class="w-full">
                                    <SelectValue
                                        placeholder="Select a Position"
                                    />
                                </SelectTrigger>
                            </FormControl>

                            <SelectContent>
                                <SelectGroup>
                                    <SelectItem
                                        v-for="position in employee_positions"
                                        :key="position.id"
                                        :value="position.uuid"
                                    >
                                        {{
                                            position.name
                                        }}
                                    </SelectItem>
                                </SelectGroup>
                            </SelectContent>
                        </Select>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <FormField name="date_from" v-slot="{ field }">
                    <FormItem>
                        <FormLabel>From</FormLabel>
                        <FormControl>
                            <Input v-model="fromDate" type="date" class="w-full" />
                        </FormControl>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <FormField name="date_to" v-slot="{ field }">
                    <FormItem>
                        <FormLabel>To</FormLabel>
                        <FormControl>
                            <Input
                               v-model="toDate"
                                type="date"
                                class="w-full"
                                :max="maxToDate"
                            />
                        </FormControl>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <FormField name="reason" v-slot="{ field }">
                    <FormItem>
                        <FormLabel>Reason (Optional)</FormLabel>
                        <FormControl>
                            <Textarea
                                v-model="reasonText"
                                placeholder="Enter reason for leave"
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
                <AlertDialogTitle>Confirm Submission</AlertDialogTitle>
                <AlertDialogDescription>
                    Once submitted, this leave request cannot be edited. Do you
                    want to proceed?
                </AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter>
                <AlertDialogCancel>Cancel</AlertDialogCancel>
                <Button @click="submitRequest" variant="bridge_digital">
                    Confirm & Submit
                </Button>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>