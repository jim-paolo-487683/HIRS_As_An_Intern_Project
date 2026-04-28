<script setup lang="ts">
import Badge from '@/components/ui/badge/Badge.vue';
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
import { ScrollArea } from '@/components/ui/scroll-area';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import Spinner from '@/components/ui/spinner/Spinner.vue';
import { Textarea } from '@/components/ui/textarea';
import { router } from '@inertiajs/vue3';
import { toTypedSchema } from '@vee-validate/zod';
import { useForm } from 'vee-validate';
import { computed, ref, watch } from 'vue';
import { toast } from 'vue-sonner';
import { z } from 'zod';

interface Asset {
    id: number;
    uuid: string;
    unit_id: string;
    name: string;
    brand: string;
    model_no: string;
    serial_no: string;
    tag: string;
    category: string;
    status: string;
    condition: string;
    quantity: number;
    remarks: string;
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
    asset: Asset;
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'submitted'): void;
}>();

const formSchema = toTypedSchema(
    z.object({
        unit_id: z.string().min(1, 'Please select an organizational unit'),
        name: z
            .string()
            .min(1, 'Name is required')
            .max(255, 'Name is too long'),

        brand: z.string().max(100, 'Brand name is too long').optional(), // Allows missing keys

        model_no: z.string().max(100, 'Model number is too long').optional(),

        serial_no: z.string().max(100, 'Serial number is too long').optional(),

        tag: z.string().max(50, 'Tag is too long').optional(),

        category: z.string().min(1, 'Category is required').max(100),

        status: z.string().min(1, 'Status is required').max(50),

        condition: z.string().min(1, 'Condition is required').max(50),

        quantity: z.number().min(0, 'Quantity cannot be negative').max(999999),

        remarks: z.string().max(500, 'Remarks are too long').optional(),
    }),
);

const categories = [
    { value: 'electronics', label: 'Electronics' },
    { value: 'ppe', label: 'Personal Protective Equipment' },
    { value: 'heavy_machinery', label: 'Heavy Machinery' },
    { value: 'furniture', label: 'Furniture' },
    { value: 'vehicle', label: 'Vehicle' },
    { value: 'other', label: 'Other' },
];

const status = [
    { value: 'available', label: 'Available' },
    { value: 'assigned', label: 'Assigned' },
    { value: 'under_maintenance', label: 'Under Maintenance' },
    { value: 'disposed', label: 'Disposed' },
    { value: 'lost', label: 'Lost' },
    { value: 'reserved', label: 'Reserved' },
];

const conditions = [
    { value: 'new', label: 'New' },
    { value: 'good', label: 'Good' },
    { value: 'fair', label: 'Fair' },
    { value: 'poor', label: 'Poor' },
];

const form = useForm({
    validationSchema: formSchema,
    initialValues: {
        // unit_id: '',
        // name: '',
        // brand: '',
        // model_no: '',
        // serial_no: '',
        // tag: '',
        // // category: '',
        // // status: '',
        // // condition: '',
        // quantity: 1,
        // remarks: '',
    },
});

watch(
    () => props.open,
    (isOpen) => {
        if (isOpen) {
            if (props.asset) {
                form.setValues({
                    unit_id: props.asset.unit_id,
                    name: props.asset.name,
                    brand: props.asset.brand ?? '',
                    model_no: props.asset.model_no ?? '',
                    serial_no: props.asset.serial_no ?? '',
                    tag: props.asset.tag ?? '',
                    category: props.asset.category,
                    status: props.asset.status,
                    condition: props.asset.condition ?? '',
                    quantity: props.asset.quantity,
                    remarks: props.asset.remarks ?? '',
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

    router.put(`/hrsetup/asset/${props.asset.uuid}`, values, {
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
        <DialogContent class="flex max-w-2xl flex-col gap-0 p-0">
            <DialogHeader class="px-4 pt-4 pb-4">
                <DialogTitle class="text-xl font-bold text-slate-900">
                    Edit Asset
                </DialogTitle>
            </DialogHeader>

            <form
                @submit="onSubmit"
                class="flex flex-1 flex-col overflow-hidden"
            >
                <!-- ScrollArea with proper height constraint -->
                <ScrollArea class="h-[80vh] rounded-md border px-6">
                    <div class="space-y-4 pt-4 pr-4 pb-4">
                        <!-- Unit Selection or Display -->
                        <FormField
                            v-if="!props.unit"
                            name="unit_id"
                            v-slot="{ componentField }"
                        >
                            <FormItem>
                                <FormLabel>Organizational Unit</FormLabel>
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
                                            <Badge
                                                variant="secondary"
                                                class="ml-2"
                                            >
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
                            <p
                                class="text-[10px] font-bold text-slate-400 uppercase"
                            >
                                Assigned Unit
                            </p>
                            <p class="text-sm font-medium text-slate-900">
                                {{ props.unit.label || props.unit.name }}
                            </p>
                        </div>

                        <!-- Asset Name (Required) -->
                        <FormField v-slot="{ componentField }" name="name">
                            <FormItem>
                                <FormLabel>Asset Name </FormLabel>
                                <FormControl>
                                    <Input
                                        placeholder="e.g. Dell Laptop XPS 15"
                                        v-bind="componentField"
                                    />
                                </FormControl>
                                <FormMessage />
                            </FormItem>
                        </FormField>

                        <!-- Brand -->
                        <FormField v-slot="{ componentField }" name="brand">
                            <FormItem>
                                <FormLabel>Brand</FormLabel>
                                <FormControl>
                                    <Input
                                        placeholder="e.g. Dell, HP, Toyota"
                                        v-bind="componentField"
                                    />
                                </FormControl>
                                <FormMessage />
                            </FormItem>
                        </FormField>

                        <!-- Model No. -->
                        <FormField v-slot="{ componentField }" name="model_no">
                            <FormItem>
                                <FormLabel>Model No.</FormLabel>
                                <FormControl>
                                    <Input
                                        placeholder="e.g. XPS-15-9520"
                                        v-bind="componentField"
                                    />
                                </FormControl>
                                <FormMessage />
                            </FormItem>
                        </FormField>

                        <!-- Serial No. -->
                        <FormField v-slot="{ componentField }" name="serial_no">
                            <FormItem>
                                <FormLabel>Serial No.</FormLabel>
                                <FormControl>
                                    <Input
                                        placeholder="e.g. SN123456789"
                                        v-bind="componentField"
                                    />
                                </FormControl>
                                <FormMessage />
                            </FormItem>
                        </FormField>

                        <!-- Tag -->
                        <FormField v-slot="{ componentField }" name="tag">
                            <FormItem>
                                <FormLabel>Tag</FormLabel>
                                <FormControl>
                                    <Input
                                        placeholder="e.g. IT-LAPTOP-001"
                                        v-bind="componentField"
                                    />
                                </FormControl>
                                <FormMessage />
                            </FormItem>
                        </FormField>

                        <!-- Category -->
                        <FormField name="category" v-slot="{ componentField }">
                            <FormItem>
                                <FormLabel>Category</FormLabel>
                                <Select v-bind="componentField">
                                    <FormControl>
                                        <SelectTrigger>
                                            <SelectValue
                                                placeholder="Select a category..."
                                            />
                                        </SelectTrigger>
                                    </FormControl>
                                    <SelectContent>
                                        <SelectItem
                                            v-for="cat in categories"
                                            :key="cat.value"
                                            :value="cat.value"
                                        >
                                            {{ cat.label }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <FormMessage />
                            </FormItem>
                        </FormField>

                        <!-- Status -->
                        <FormField name="status" v-slot="{ componentField }">
                            <FormItem>
                                <FormLabel>Status</FormLabel>
                                <Select v-bind="componentField">
                                    <FormControl>
                                        <SelectTrigger>
                                            <SelectValue
                                                placeholder="Select a status..."
                                            />
                                        </SelectTrigger>
                                    </FormControl>
                                    <SelectContent>
                                        <SelectItem
                                            v-for="stat in status"
                                            :key="stat.value"
                                            :value="stat.value"
                                        >
                                            {{ stat.label }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <FormMessage />
                            </FormItem>
                        </FormField>

                        <!-- Condition -->
                        <FormField name="condition" v-slot="{ componentField }">
                            <FormItem>
                                <FormLabel>Condition</FormLabel>
                                <Select v-bind="componentField">
                                    <FormControl>
                                        <SelectTrigger>
                                            <SelectValue
                                                placeholder="Select a condition..."
                                            />
                                        </SelectTrigger>
                                    </FormControl>
                                    <SelectContent>
                                        <SelectItem
                                            v-for="cond in conditions"
                                            :key="cond.value"
                                            :value="cond.value"
                                        >
                                            {{ cond.label }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <FormMessage />
                            </FormItem>
                        </FormField>

                        <!-- Quantity -->
                        <FormField v-slot="{ componentField }" name="quantity">
                            <FormItem>
                                <FormLabel>Quantity</FormLabel>
                                <FormControl>
                                    <Input
                                        type="number"
                                        placeholder="e.g. 1"
                                        v-bind="componentField"
                                    />
                                </FormControl>
                                <FormMessage />
                            </FormItem>
                        </FormField>

                        <!-- Remarks -->
                        <FormField v-slot="{ componentField }" name="remarks">
                            <FormItem>
                                <FormLabel>Remarks</FormLabel>
                                <FormControl>
                                    <Textarea
                                        placeholder="Additional notes or comments..."
                                        class="min-h-[100px]"
                                        v-bind="componentField"
                                    />
                                </FormControl>
                                <FormMessage />
                            </FormItem>
                        </FormField>

                        <DialogFooter>
                            <Button
                                variant="bridge_digital"
                                type="submit"
                                :disabled="spinner"
                            >
                                <Spinner v-if="spinner" class="mr-2 h-4 w-4" />
                                Save Asset
                            </Button>
                        </DialogFooter>
                    </div>
                </ScrollArea>
            </form>
        </DialogContent>
    </Dialog>
</template>
