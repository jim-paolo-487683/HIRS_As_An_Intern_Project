<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

import {
    Dialog,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';

import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

import { shift_store } from '@/routes';

interface Department {
    id: number;
    department_name: string;
    department_code: string;
}

const props = defineProps<{
    departments: Department[];
}>();

const emit = defineEmits(['submitted']);

// controls the dialog
const open = ref(false);

// inertia form
const form = useForm({
    shift_name: '',
    department_id: '',
    start_time: '',
    end_time: '',
});

// submit handler
const handleSubmit = () => {
    form.post(shift_store().url, {
        onSuccess: () => {
            emit('submitted');
            form.reset();
            open.value = false;
        },
    });
};
</script>

<template>
    <Dialog v-model:open="open">
        <!-- TRIGGER BUTTON -->
        <DialogTrigger as-child>
            <Button class="bg-[#349083] text-white hover:opacity-90">
                Add Shift
            </Button>
        </DialogTrigger>

        <!-- TELEPORT FIXES ALL DIALOG NOT SHOWING ISSUES -->
        <Teleport to="body">
            <DialogContent class="z-[99999] max-w-xl bg-white p-6">
                <DialogHeader>
                    <DialogTitle class="text-xl font-semibold">
                        Add New Shift
                    </DialogTitle>
                </DialogHeader>

                <form class="space-y-8" @submit.prevent="handleSubmit">
                    <!-- SHIFT NAME -->
                    <div class="space-y-2">
                        <Label>Shift Name</Label>
                        <Input
                            v-model="form.shift_name"
                            placeholder="Enter shift name"
                        />
                        <p
                            v-if="form.errors.shift_name"
                            class="text-xs text-red-600"
                        >
                            {{ form.errors.shift_name }}
                        </p>
                    </div>

                    <!-- DEPARTMENT -->
                    <div class="space-y-2">
                        <Label>Department</Label>
                        <Select v-model="form.department_id">
                            <SelectTrigger>
                                <SelectValue placeholder="Select Department" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="dept in props.departments"
                                    :key="dept.id"
                                    :value="dept.id"
                                >
                                    {{ dept.department_name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <p
                            v-if="form.errors.department_id"
                            class="text-xs text-red-600"
                        >
                            {{ form.errors.department_id }}
                        </p>
                    </div>

                    <!-- TIMES -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <Label>Start Time</Label>
                            <Input v-model="form.start_time" type="time" />
                            <p
                                v-if="form.errors.start_time"
                                class="text-xs text-red-600"
                            >
                                {{ form.errors.start_time }}
                            </p>
                        </div>

                        <div>
                            <Label>End Time</Label>
                            <Input v-model="form.end_time" type="time" />
                            <p
                                v-if="form.errors.end_time"
                                class="text-xs text-red-600"
                            >
                                {{ form.errors.end_time }}
                            </p>
                        </div>
                    </div>

                    <!-- BUTTON FOOTER -->
                    <DialogFooter class="mt-4 flex justify-end gap-3">
                        <Button variant="outline" @click="open = false">
                            Cancel
                        </Button>

                        <Button
                            type="submit"
                            :disabled="form.processing"
                            class="bg-gradient-to-r from-[#349083] to-[#e3ea4e] text-white"
                        >
                            Submit
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Teleport>
    </Dialog>
</template>
