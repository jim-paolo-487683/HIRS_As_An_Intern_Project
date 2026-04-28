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
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import Spinner from '@/components/ui/spinner/Spinner.vue';
import { asset_update, company_store, company_update } from '@/routes';
import { useForm } from '@inertiajs/vue3';
import { watch } from 'vue';
import { computed, defineEmits, defineProps, ref } from 'vue';
import { toast } from 'vue-sonner';



interface Asset {
    id: number;
    uuid: string;
    name: string;
    category: string;
    total_quantity: string;
    remarks: string;
}

const props = defineProps<{
    open: boolean;
    asset: Asset | null;
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'submitted'): void;
}>();

const form = useForm({
    name: '',
    category: '',
    total_quantity: '',
    remarks: '',
});



watch(
    () => props.asset,
    (newShift) => {
        if (newShift) {
            form.name = newShift.name;
            form.category = newShift.category;
            form.total_quantity = newShift.total_quantity;
            form.remarks = newShift.remarks;

        } else {
            // Reset form if null shift
            form.name = '';
            form.category = '';
            form.total_quantity = '';
            form.remarks = '';
        }
    },
    { immediate: true },
);


const isOpen = computed({
    get: () => props.open,
    set: (value: boolean) => emit('update:open', value),
});

const showspinner = ref(false);
const handleSubmit = () => {
    showspinner.value = true;
    if (!props.asset) return;
    form.put(asset_update({ asset: props.asset.uuid }).url, {
        onSuccess: () => {
            (toast('Asset Updated', {
                description: 'Asset successfully update.',
            }),
                form.reset());
            emit('update:open', false);
            emit('submitted');
            showspinner.value = false;
        },
    });
};
</script>

<template>
    <Dialog v-model:open="isOpen">
        <DialogContent class="max-w-xl rounded-lg bg-white p-6 shadow-lg">
            <DialogHeader>
                <DialogTitle class="text-xl font-bold text-gray-800"
                    >Edit Asset</DialogTitle
                >
            </DialogHeader>
            <form class="mt-4 space-y-6" @submit.prevent="handleSubmit">
                <!-- SHIFT NAME -->
                <div class="space-y-2">
                    <Label class="block text-sm font-medium text-gray-700"
                        >Asset Name</Label
                    >
                    <Input v-model="form.name" class="w-full" />
                    <p v-if="form.errors.name" class="text-xs text-red-600">
                        {{ form.errors.name }}
                    </p>
                </div>
        
                <div class="space-y-2">
                    <Label class="block text-sm font-medium text-gray-700"
                        >Category</Label
                    >
                    <Select v-model="form.category">
                        <SelectTrigger class="w-full">
                            <SelectValue placeholder="Select Category" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="Computer">Computer</SelectItem>
                            <SelectItem value="PPE">PPE</SelectItem>
                            <SelectItem value="Tool">Tool</SelectItem>
                            <SelectItem value="Other">Other</SelectItem>
                        </SelectContent>
                    </Select>
                    <p v-if="form.errors.category" class="text-xs text-red-600">
                        {{ form.errors.category }}
                    </p>
                </div>
          
                <div class="space-y-2">
                    <Label class="block text-sm font-medium text-gray-700">
                        Total Quantity</Label
                    >
                    <Input v-model="form.total_quantity" class="w-full" />
                    <p
                        v-if="form.errors.total_quantity"
                        class="text-xs text-red-600"
                    >
                        {{ form.errors.total_quantity }}
                    </p>
                </div>
                <div class="space-y-2">
                    <Label class="block text-sm font-medium text-gray-700">
                        Remarks</Label
                    >
                    <Input v-model="form.remarks" class="w-full" />
                    <p v-if="form.errors.remarks" class="text-xs text-red-600">
                        {{ form.errors.remarks }}
                    </p>
                </div>

                <DialogFooter class="mt-6 flex justify-end gap-3">
                    <DialogClose as-child>
                        <Button variant="outline" class="px-4 py-2"
                            >Cancel</Button
                        >
                    </DialogClose>
                    <Button
                        type="submit"
                        :disabled="form.processing"
                        class="bg-gradient-to-r from-[#349083] to-[#e3ea4e] px-4 py-2 text-white"
                    >
                        <Spinner v-if="showspinner" />
                        Submit
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
