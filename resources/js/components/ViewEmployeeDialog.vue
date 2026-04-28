<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { ref, watch } from 'vue';

const props = defineProps({
    employee: { type: Object, required: true },
    open: { type: Boolean, default: false },
});

const emit = defineEmits(['update:open']);

const employeeData = ref({ ...props.employee });

// Watch for prop changes
watch(
    () => props.employee,
    (newVal) => {
        employeeData.value = { ...newVal };
    },
    { deep: true, immediate: true },
);

const closeDialog = () => {
    emit('update:open', false);
};
</script>

<template>
    <Dialog v-model:open="props.open">
        <DialogContent
            class="max-w-2xl rounded-3xl border border-gray-100 bg-white p-6 shadow-xl sm:p-8"
        >
            <!-- Header -->
            <DialogHeader>
                <DialogTitle class="text-xl font-bold text-gray-900">
                    Employee Details
                </DialogTitle>
            </DialogHeader>

            <!-- Profile Section -->
            <div
                class="mt-6 flex flex-col items-start gap-6 border-b border-gray-100 pb-6 sm:flex-row sm:items-center"
            >
                <div
                    class="flex h-20 w-20 items-center justify-center rounded-full bg-gradient-to-tr from-[#349083] to-[#e3ea4e] text-2xl font-bold text-white"
                >
                    {{
                        (employeeData.first_name[0] || '') +
                        (employeeData.last_name[0] || '')
                    }}
                </div>
                <div class="flex flex-col gap-1">
                    <span class="text-sm text-gray-500"> Name</span>
                    <span class="text-lg font-semibold text-gray-900">
                        {{ employeeData.first_name }}
                        {{ employeeData.middle_name }}
                        {{ employeeData.last_name }}
                    </span>
                </div>
            </div>

            <!-- Details Grid -->
            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2">
                <!-- Departments -->
                <div>
                    <span class="text-sm text-gray-500">Department/s</span>
                    <div class="mt-1 flex flex-wrap gap-2">
                        <Badge
                            v-if="!employeeData.departments?.length"
                            class="bg-gray-300 text-gray-800"
                        >
                            N/A
                        </Badge>
                        <template v-else>
                            <Badge
                                v-for="dept in employeeData.departments"
                                :key="dept.id"
                                class="bg-gradient-to-tr from-blue-400 to-blue-600 text-white"
                            >
                                {{ dept.department_name }}
                            </Badge>
                        </template>
                    </div>
                </div>

                <!-- Role -->
                <div>
                    <span class="text-sm text-gray-500">Role</span>
                    <span class="mt-1 block font-medium text-gray-900">
                        {{ employeeData.role_name }}
                    </span>
                </div>

                <!-- Shift -->
                <div>
                    <span class="text-sm text-gray-500">Shift</span>
                    <span class="mt-1 block font-medium text-gray-900">
                        {{ employeeData.shift_name || 'N/A' }}
                    </span>
                </div>

                <div>
                    <span class="text-sm text-gray-500">Salary</span>
                    <span class="mt-1 block font-medium text-gray-900">
                        {{ employeeData.salary || 'N/A' }}
                    </span>
                </div>

                <!-- Status -->
                <div>
                    <span class="text-sm text-gray-500">Status</span>
                    <Badge
                        :class="{
                            'bg-green-500 text-white':
                                employeeData.status === 'Active',
                            'bg-red-500 text-white':
                                employeeData.status === 'Terminated',
                            'bg-yellow-400 text-gray-800':
                                employeeData.status === 'InActive',
                        }"
                        class="mt-1 block"
                    >
                        {{ employeeData.status }}
                    </Badge>
                </div>

                <!-- Hire Date -->
                <div>
                    <span class="text-sm text-gray-500">Hire Date</span>
                    <span class="mt-1 block font-medium text-gray-900">
                        {{ employeeData.hire_date }}
                    </span>
                </div>

                <!-- Contact Number -->

                <div>
                    <span class="text-sm text-gray-500">Email</span>
                    <span class="mt-1 block font-medium text-gray-900">
                        {{ employeeData.email }}
                    </span>
                </div>
                <div>
                    <span class="text-sm text-gray-500">Contact</span>
                    <span class="mt-1 block font-medium text-gray-900">
                        {{ employeeData.contact_number }}
                    </span>
                </div>

                <!-- Address -->
                <div class="sm:col-span-2">
                    <span class="text-sm text-gray-500">Address</span>
                    <span class="mt-1 block font-medium text-gray-900">
                        {{ employeeData.address }}
                    </span>
                </div>
            </div>

            <!-- Footer -->
            <DialogFooter class="mt-6 justify-end">
                <DialogClose>
                    <Button variant="outline" @click="closeDialog">
                        Close
                    </Button>
                </DialogClose>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
