<script setup lang="ts">
import Badge from '@/components/ui/badge/Badge.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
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
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import Spinner from '@/components/ui/spinner/Spinner.vue';
import { router } from '@inertiajs/vue3';
import { toTypedSchema } from '@vee-validate/zod';
import { useForm } from 'vee-validate';
import { computed, ref, watch } from 'vue'; // Added watch
import { toast } from 'vue-sonner';
import { z } from 'zod';


interface Position {
    uuid: string;
    unit_id: string;
    name: string;
    slots: number;
    is_fs: boolean;
    unit: Unit;
}

interface Unit {
    uuid: string;
    name: string;
    type: string;
}


const props = defineProps<{
    open: boolean;
    unit?: any;
    units?: Unit[];
    position: Position;
}>();


const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'submitted'): void;
}>();

const formSchema = toTypedSchema(
    z.object({
        unit_id: z.string().min(1, 'Please select an organizational unit'),
        name: z.string().min(1, 'Name is required'),
        slots: z.coerce.number().min(1, 'Minimum 1 slot required'), // Added coerce for HTML inputs
        is_fs: z.boolean().default(false),
    }),
);

const form = useForm({
    validationSchema: formSchema,
    initialValues: {
        unit_id: '',
        name: '',
        slots: 1,
        is_fs: false,
    },
});

watch(
    () => [props.open, props.unit],
    ([isOpen, unit]) => {
        if (isOpen && unit) {
            form.setFieldValue('unit_id', unit.uuid);
        } else if (isOpen && !unit) {
            form.resetForm();
        }
    },
    { immediate: true },
);

watch(
    () => props.open,
    (isOpen) => {
        if (isOpen) {
        
            if (props.position) {
                form.setValues({
                    unit_id: props.position.unit_id,
                    name: props.position.name,
                    slots: props.position.slots,
                    is_fs: !!props.position.is_fs, // Ensure boolean
                });
            } else if (props.unit) {
               
                form.setFieldValue('unit_id', props.unit.uuid);
            }
        } else {
            // When closing, clear everything
            form.resetForm();
        }
    },
    { immediate: true },
);


const isOpen = computed({
    get: () => props.open,
    set: (value: boolean) => emit('update:open', value),
});

const spinner = ref(false);

const onSubmit = form.handleSubmit((values) => {
    spinner.value = true;

    router.put(`/hrsetup/position/${props.position.uuid}`, values, {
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
                    >Edit Position</DialogTitle
                >
            </DialogHeader>

            <form @submit="onSubmit" class="space-y-6 py-4">
                <FormField
                    v-if="!props.unit"
                    name="unit_id"
                    v-slot="{ componentField }"
                >
                    <FormItem>
                        <FormLabel>Organizational Unit </FormLabel>
                        <Select v-bind="componentField">
                            <FormControl>
                                <SelectTrigger>
                                    <SelectValue
                                        placeholder="Select a unit..."
                                    />
                                </SelectTrigger>
                            </FormControl>
                            <SelectContent>
                                <SelectItem
                                    v-for="unit in units"
                                    :key="unit.uuid"
                                    :value="unit.uuid"
                                >
                                    {{ unit.name }}
                                    <Badge variant="secondary" class="ml-2">
                                        {{ unit.type }}
                                    </Badge>
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <div
                    v-else
                    class="rounded-md border border-slate-200 bg-slate-50 p-3"
                >
                    <p class="text-[10px] font-bold text-slate-400 uppercase">
                        Assigned Unit
                    </p>
                    <p class="text-sm font-medium text-slate-900">
                        {{ props.unit.label || props.unit.name }}
                    </p>
                </div>

                <FormField v-slot="{ componentField }" name="name">
                    <FormItem>
                        <FormLabel>Position Name </FormLabel>
                        <FormControl>
                            <Input
                                placeholder="e.g. Senior Software Engineer"
                                v-bind="componentField"
                            />
                        </FormControl>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <FormField v-slot="{ componentField }" name="slots">
                    <FormItem>
                        <FormLabel>Available Slot(s) </FormLabel>
                        <FormControl>
                            <Input type="number" v-bind="componentField" />
                        </FormControl>
                        <FormMessage />
                    </FormItem>
                </FormField>

                <FormField v-slot="{ value, setValue }" name="is_fs">
                    <FormItem
                        class="flex flex-row items-start space-y-0 space-x-3 rounded-md border p-4 shadow-sm"
                    >
                        <FormControl>
                            <Checkbox
                                :model-value="value"
                                @update:model-value="setValue"
                            />
                        </FormControl>

                        <div class="space-y-1 leading-none">
                            <FormLabel>Set As Field Status</FormLabel>
                            <p class="text-xs text-muted-foreground">
                                Flagged for operational field deployment.
                            </p>
                        </div>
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
