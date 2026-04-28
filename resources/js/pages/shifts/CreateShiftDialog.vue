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
import { computed, ref } from 'vue'; // Added watch
import { toast } from 'vue-sonner';
import { z } from 'zod';

const props = defineProps<{
    open: boolean;
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'submitted'): void;
}>();

const formSchema = toTypedSchema(
    z.object({
        name: z.string().min(1, 'Name is required'),
    }),
);

const form = useForm({
    validationSchema: formSchema,
    initialValues: {
        name: '',
    },
});

// FIX 1: Ensure unit_id updates when the props change (Dialog re-use)
// watch(
//     () => [props.open, props.unit],
//     ([isOpen, unit]) => {
//         if (isOpen && unit) {
//             form.setFieldValue('unit_id', unit.uuid);
//         } else if (isOpen && !unit) {
//             form.setFieldValue('unit_id', '');
//         }
//     },
//     { immediate: true },
// );

const isOpen = computed({
    get: () => props.open,
    set: (value: boolean) => emit('update:open', value),
});

const spinner = ref(false);

const onSubmit = form.handleSubmit((values) => {
    spinner.value = true;

    router.post('/hrsetup/shift-store', values, {
        onSuccess: () => {
            spinner.value = false;
            toast.success(`${values.name} Created`);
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
                    >Create Shift</DialogTitle
                >
            </DialogHeader>

            <form @submit="onSubmit" class="space-y-6 py-4">
                <FormField v-slot="{ componentField }" name="name">
                    <FormItem>
                        <FormLabel>Shift Name </FormLabel>
                        <FormControl>
                            <Input
                                placeholder="e.g. Regular Shift"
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
                        Save Shift
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
