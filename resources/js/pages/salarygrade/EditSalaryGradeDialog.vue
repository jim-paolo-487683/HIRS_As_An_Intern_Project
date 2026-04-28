<script setup lang="ts">
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogFooter,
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
import { router } from '@inertiajs/vue3';
import { toTypedSchema } from '@vee-validate/zod';
import { useForm } from 'vee-validate';
import { computed, ref, watch } from 'vue'; // Added watch
import { toast } from 'vue-sonner';
import { z } from 'zod';

interface SalaryGrade {
    id: number;
    uuid: string;
    name: string;
    min_salary: number;
    mid_salary: number;
    max_salary: number;
}
const props = defineProps<{
    open: boolean;
    salarygrade: SalaryGrade;
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'submitted'): void;
}>();

const formSchema = toTypedSchema(
    z.object({
        name: z.string().min(1, 'Name is required'),

        min_salary: z.coerce
            .number()
            .min(1, 'Minimum 1 is required')
            .max(1000000, 'Value too high'),

        mid_salary: z.coerce
            .number()
            .min(1, 'Minimum 1 is required')
            .max(1000000, 'Value too high'),

        max_salary: z.coerce
            .number()
            .min(1, 'Minimum 1 is required')
            .max(1000000, 'Value too high'),
    }),
);

const form = useForm({
    validationSchema: formSchema,
    initialValues: {
        name: '',
        min_salary: 1,
        mid_salary: 1,
        max_salary: 1,
    },
});

watch(
    () => props.open,
    (isOpen) => {
        if (isOpen) {
            if (props.salarygrade) {
                form.setValues({
                    name: props.salarygrade.name,
                    min_salary: props.salarygrade.min_salary,
                    mid_salary: props.salarygrade.mid_salary,
                    max_salary: props.salarygrade.max_salary,
                });
            }
        } else {
            form.resetForm();
        }
    },
    { immediate: true },
);
// FIX 1: Ensure unit_id updates when the props change (Dialog re-use)

const isOpen = computed({
    get: () => props.open,
    set: (value: boolean) => emit('update:open', value),
});

const spinner = ref(false);

const onSubmit = form.handleSubmit((values) => {
    spinner.value = true;

    router.post('/hrsetup/salarygrade-store', values, {
        onSuccess: () => {
            spinner.value = false;
            toast.success(`${values.name} Updated`);
            form.resetForm();
            isOpen.value = false;
            emit('submitted');
        },
        onError: (errors) => {
            spinner.value = false;
            form.setErrors(errors);
            toast.error('Submission Failed');
        },
    });
});
</script>

<template>
    <Dialog v-model:open="isOpen">
        <DialogContent class="max-w-md rounded-lg bg-white p-6 shadow-lg">
            <DialogHeader>
                <DialogTitle class="text-xl font-bold text-slate-900"
                    >Create Salary Grade</DialogTitle
                >
            </DialogHeader>

            <form @submit="onSubmit" class="space-y-6 py-4">
                <FormField v-slot="{ componentField }" name="name">
                    <FormItem>
                        <FormLabel>Salary Grade Name</FormLabel>
                        <FormControl>
                            <Input
                                placeholder="e.g. Grade 4 (Mid)"
                                v-bind="componentField"
                            />
                        </FormControl>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <FormField v-slot="{ componentField }" name="min_salary">
                    <FormItem>
                        <FormLabel>Minimum Salary </FormLabel>
                        <FormControl>
                            <Input
                                placeholder="e.g. 14590"
                                type="number"
                                v-bind="componentField"
                            />
                        </FormControl>
                        <FormMessage />
                    </FormItem>
                </FormField>
                <FormField v-slot="{ componentField }" name="mid_salary">
                    <FormItem>
                        <FormLabel>Middle Salary </FormLabel>
                        <FormControl>
                            <Input
                                placeholder="e.g. 4000"
                                type="number"
                                v-bind="componentField"
                            />
                        </FormControl>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <FormField v-slot="{ componentField }" name="max_salary">
                    <FormItem>
                        <FormLabel>Maximum Salary </FormLabel>
                        <FormControl>
                            <Input
                                placeholder="e.g. 120000"
                                type="number"
                                v-bind="componentField"
                            />
                        </FormControl>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <DialogFooter class="gap-2">
                    <!-- <DialogClose as-child>
                        <Button
                            variant="ghost"
                            type="button"
                            :disabled="spinner"
                            >Cancel</Button
                        >
                    </DialogClose> -->
                    <Button
                        variant="bridge_digital"
                        type="submit"
                        :disabled="spinner"
                    >
                        <Spinner v-if="spinner" class="mr-2 h-4 w-4" />
                        Save Position
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
