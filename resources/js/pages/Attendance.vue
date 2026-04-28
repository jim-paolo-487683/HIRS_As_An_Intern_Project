<script setup lang="ts">
import BaseSearch from '@/components/BaseSearch.vue';
import BaseTable from '@/components/BaseTable.vue';
import { Label } from '@/components/ui/label';
import { Input } from '@/components/ui/input';

import { Tabs, TabsContent } from '@/components/ui/tabs';
import AppLayout from '@/layouts/AppLayout.vue';
import { attendance, create_attendance } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Users2 } from 'lucide-vue-next';
import { computed, defineProps, ref } from 'vue';
const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Attendance', href: attendance().url },
];

const activeTab = ref('employees'); // default tab

const tabs = [
    {
        value: 'employees',
        label: 'Employees Filtered by Department',
        icon: Users2,
    },
];

interface EmployeePaginationData {
    data: Employee[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

interface Employee {
    uuid: string;
    first_name: string;
    middle_name?: string | null;
    last_name: string;
    date_of_birth: string;
    address: string;
    email: string;
    contact_number: string;
    department: {
        uuid: string;
        department_name: string;
    };
    shift: {
        uuid: string;
        shift_name: string;
    };
    salary: string;
    hire_date: string;
    status: string;
}

const props = defineProps<{
    employees: EmployeePaginationData;
}>();

///////////////////////////////////////////

const formattedEmployees = computed(() => {
    return (
        props.employees?.data?.map((employee) => ({
            uuid: employee.uuid,
            first_name: employee.first_name,
            middle_name: employee.middle_name,
            last_name: employee.last_name,
            date_of_birth: employee.date_of_birth,
            address: employee.address,
            email: employee.email,
            contact_number: employee.contact_number,
            department_name: employee.department?.department_name ?? 'N/A',
            shift_name: employee.shift?.shift_name ?? 'N/A',
            salary: employee.salary,
            hire_date: employee.hire_date,
            status: employee.status,
            raw: employee,
        })) || []
    );
});

// Search term
const searchQuery = ref('');

const filteredEmployees = computed(() => {
    if (!searchQuery.value) return formattedEmployees.value;
    return formattedEmployees.value.filter((shift) =>
        shift.shift_name
            .toLowerCase()
            .includes(searchQuery.value.toLowerCase()),
    );
});

const createAttendance = (row: any) => {
    router.get(create_attendance({ employee: row.uuid }).url);
};

// const createAttendance = (row: any) => {
//     router.get(create_attendance({ employee: row.uuid }).url, {
//         start_date: form.start_date,
//         length_of_days: form.length_of_days
//     });
// };

// const form = useForm({
//     start_date: '',
//     length_of_days: ''
// });
</script>

<template>
    <Head title="Attendance" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 p-6">
            <Tabs v-model="activeTab" class="w-full">
                <div
                    class="flex flex-col items-center justify-between gap-2.5 overflow-x-auto whitespace-nowrap md:flex-row md:gap-0"
                ></div>

                <!-- Search Bar -->
                <div class="mt-4">
                    <BaseSearch
                        v-model="searchQuery"
                        :placeholder="`Search ${activeTab}...`"
                    />
                </div>

                <div class="mt-4">
                    <Label>Choose an employee to create attendance</Label>
                </div>

                <!-- <div class="mt-4 max-w-64">
                    <Label>Start Date</Label>
                    <Input
                        v-model="form.start_date"
                        type="date"
                        placeholder="Enter Date"
                    />
                </div>

                <div class="mt-4 max-w-30">
                    <Label>Length of days</Label>
                    <Input
                        v-model="form.length_of_days"
                        type="number"
                        placeholder="Enter Length of Days"
                    />
                </div> -->

                <TabsContent value="employees" class="mt-4">
                    <div>
                        <BaseTable
                            :columns="[
                                { key: 'id', label: 'ID' },
                                { key: 'first_name', label: 'First Name' },
                                {
                                    key: 'middle_name',
                                    label: 'Middle Name',
                                },
                                { key: 'last_name', label: 'Last Name' },
                                { key: 'email', label: 'Email' },
                                {
                                    key: 'contact_number',
                                    label: 'Contact Number',
                                },
                                {
                                    key: 'department_name',
                                    label: 'Department Name',
                                },
                                { key: 'shift_name', label: 'Shift Name' },
                            ]"
                            :rows="filteredEmployees"
                            @row-click="createAttendance"
                        >
                            <!-- Action buttons -->
                            <template #actions="{ row }"> </template>
                        </BaseTable>
                    </div>
                </TabsContent>
            </Tabs>
        </div>
    </AppLayout>
</template>
``