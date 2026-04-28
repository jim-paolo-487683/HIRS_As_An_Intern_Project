<script setup lang="ts">
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import Spinner from '@/components/ui/spinner/Spinner.vue';
import { accountability_store } from '@/routes';
import { useForm } from '@inertiajs/vue3';
import { computed, defineEmits, defineProps, ref } from 'vue';
import { toast } from 'vue-sonner';

interface Asset {
    uuid: string;
    name: string;
    total_quantity: number;
}

interface Employee {
    uuid: string;
    first_name: string;
    last_name: string;
}

const props = defineProps<{
    open: boolean;
    assets: Asset[];
    employees: Employee[];
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'submitted'): void;
}>();

const form = useForm({
    employee_uuid: '',
    asset_uuid: '',
    remarks: '',
});

const isOpen = computed({
    get: () => props.open,
    set: (value: boolean) => emit('update:open', value),
});

const showspinner = ref(false);

const handleSubmit = () => {
    if (!form.employee_uuid || !form.asset_uuid) {
        toast.error('Please select an employee and an asset.');
        return;
    }

    showspinner.value = true;
    form.post(accountability_store().url, {
        onSuccess: () => {
            form.reset();
            emit('update:open', false);
            emit('submitted');
            showspinner.value = false;
            toast.success('Asset assigned successfully!');
        },
        onError: (errors) => {
            console.error(errors);
            showspinner.value = false;
            toast.error('Failed to assign asset');
        },
    });
};
</script>

<template>
    <Dialog v-model:open="isOpen">
        <DialogContent class="max-w-xl rounded-lg bg-white p-6 shadow-lg">
            <DialogHeader>
                <DialogTitle class="text-xl font-bold text-gray-800">
                    Assign Asset
                </DialogTitle>
            </DialogHeader>
            <form class="mt-4 space-y-6" @submit.prevent="handleSubmit">
                <!-- Employee -->
                <div class="space-y-2">
                    <Label>Employee</Label>
                    <Select v-model="form.employee_uuid">
                        <SelectTrigger class="w-full">
                            <SelectValue placeholder="Select Employee" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="emp in props.employees"
                                :key="emp.uuid"
                                :value="emp.uuid"
                            >
                                {{ emp.first_name }} {{ emp.last_name }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>

                <!-- Asset -->
                <div class="space-y-2">
                    <Label>Asset</Label>
                    <Select v-model="form.asset_uuid">
                        <SelectTrigger class="w-full">
                            <SelectValue placeholder="Select Asset" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="asset in props.assets"
                                :key="asset.uuid"
                                :value="asset.uuid"
                            >
                                {{ asset.name }} ({{
                                    asset.total_quantity
                                }}
                                available)
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>

                <!-- Remarks -->
                <div class="space-y-2">
                    <Label>Remarks</Label>
                    <input
                        v-model="form.remarks"
                        class="w-full rounded border px-3 py-2"
                        placeholder="Optional remarks"
                    />
                </div>

                <DialogFooter class="mt-6 flex justify-end gap-3">
                    <DialogClose as-child>
                        <Button variant="outline">Cancel</Button>
                    </DialogClose>
                    <Button
                        type="submit"
                        :disabled="form.processing"
                        class="flex items-center gap-2 bg-gradient-to-r from-[#349083] to-[#e3ea4e] px-4 py-2 text-white"
                    >
                        <Spinner v-if="showspinner" />
                        Assign
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
