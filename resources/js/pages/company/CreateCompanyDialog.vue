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
import { company_store } from '@/routes';
import { useForm } from '@inertiajs/vue3';
import { computed, defineEmits, defineProps, ref } from 'vue';
import { toast } from 'vue-sonner';

const props = defineProps<{
    open: boolean;
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'submitted'): void;
}>();

const form = useForm({
    company_name: '',
    company_code: '',
    company_status: '',
});

const isOpen = computed({
    get: () => props.open,
    set: (value: boolean) => emit('update:open', value),
});

const showspinner = ref(false);
const handleSubmit = () => {
    showspinner.value = true;
    form.post(company_store().url, {
        onSuccess: () => {
            form.reset();
            emit('update:open', false);
            emit('submitted');
            showspinner.value = false;
            toast.success('Company saved successfully!');
        },
        onError: (errors) => {
            console.error(errors);
            toast.error('Failed to save shift');
        },
    });
};
</script>

<template>
    <Dialog v-model:open="isOpen">
        <DialogContent class="max-w-xl rounded-lg bg-white p-6 shadow-lg">
            <DialogHeader>
                <DialogTitle class="text-xl font-bold text-gray-800"
                    >Add New Company</DialogTitle
                >
            </DialogHeader>
            <form class="mt-4 space-y-6" @submit.prevent="handleSubmit">
                <!-- SHIFT NAME -->
                <div class="space-y-2">
                    <Label class="block text-sm font-medium text-gray-700"
                        >Company Name</Label
                    >
                    <Input v-model="form.company_name" class="w-full" />
                    <p
                        v-if="form.errors.company_name"
                        class="text-xs text-red-600"
                    >
                        {{ form.errors.company_name }}
                    </p>
                </div>
                <div class="space-y-2">
                    <Label class="block text-sm font-medium text-gray-700"
                        >Company Code</Label
                    >
                    <Input v-model="form.company_code" class="w-full" />
                    <p
                        v-if="form.errors.company_code"
                        class="text-xs text-red-600"
                    >
                        {{ form.errors.company_code }}
                    </p>
                </div>
                <div class="space-y-2">
                    <Label class="block text-sm font-medium text-gray-700"
                        >Status</Label
                    >
                    <Select v-model="form.company_status">
                        <SelectTrigger class="w-full">
                            <SelectValue placeholder="Select Status" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="Active">Active</SelectItem>
                            <SelectItem value="InActive">InActive</SelectItem>
                        </SelectContent>
                    </Select>
                    <p
                        v-if="form.errors.company_status"
                        class="text-xs text-red-600"
                    >
                        {{ form.errors.company_status }}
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
