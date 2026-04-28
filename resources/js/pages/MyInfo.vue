<script setup lang="ts">
import { Badge } from '@/components/ui/badge';

import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { Book, Box, Briefcase, Heart, User } from 'lucide-vue-next';
import { ref } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [{ title: 'My Info', href: '/myinfo' }];

const activeTab = ref('personal'); // default tab

const tabs = [
    { value: 'personal', label: 'Personal', icon: User },
    { value: 'position', label: 'Position', icon: Briefcase },
    { value: 'assets', label: 'Assets', icon: Box },

    //these will be temporarily empty
    { value: 'training', label: 'Training', icon: Book },
    { value: 'benefits', label: 'Benefits', icon: Heart },
];



interface Position {
    id: number;
    uuid: string;
    name: string;
}

interface Shift {
    id: number;
    uuid: string;
    name: string;
}

interface Employee {
    id: number;
    uuid: string;
    first_name: string;
    middle_name?: string;
    last_name: string;
    date_of_birth: string;
    age?: number;
    gender: 'Male' | 'Female' | 'Other';
    civil_status: string;
    religion?: string;
    blood_type?: string;
    height?: number;
    weight?: number;
    address: string;
    email: string;
    contact_number: string;
    position: Position;
    position_uuid: string;
    shift: Shift;
    shift_uuid: string;
    // departments?: Department[];
    area?: string;
    division?: string;
    section?: string;
    salary: number;
    status: 'Active' | 'InActive' | 'Terminated';
    hire_date: string;
    emergency_name: string;
    emergency_relation: string;
    emergency_contact: string;
    emergency_alt_contact?: string;
    emergency_address?: string;
    father_name?: string;
    father_contact?: string;
    father_address?: string;
    mother_name?: string;
    mother_contact?: string;
    mother_address?: string;
    spouse_name?: string;
    spouse_contact?: string;
    spouse_address?: string;
}

const props = defineProps<{ user: any }>();

console.log(props.user);


</script>

<template>
    <Head title="My Info" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-8 p-6">
            <!-- Header -->
            <div
                class="sticky top-0 z-20 flex flex-col gap-6 rounded-xl border bg-white p-6 shadow-md md:flex-row md:items-center md:justify-between"
            >
                <div class="flex items-center gap-4">
                    <div
                        class="flex h-20 w-20 items-center justify-center rounded-full bg-muted text-3xl font-semibold text-white"
                    >
                        {{
                            (props.user.employee.first_name[0] || '') +
                            (props.user.employee.last_name[0] || '')
                        }}
                    </div>
                    <div class="flex flex-col">
                        <h2 class="text-2xl font-semibold">
                            {{ props.user.name }}
                        </h2>
                        <!-- <p class="text-sm text-muted-foreground">
                            {{ props.user.employee.position.name }}
                        </p> -->
                    </div>
                </div>
            </div>

            <!-- Tabs -->
             <Tabs v-model="activeTab" class="w-full">
                <TabsList
                    class="flex w-full justify-start gap-2 overflow-x-auto"
                >
                    <TabsTrigger
                        v-for="tab in tabs"
                        :key="tab.value"
                        :value="tab.value"
                        class="flex-shrink-0"
                    >
                        <div class="flex items-center gap-2">
                            <component :is="tab.icon" class="h-4 w-4" />
                            <span>{{ tab.label }}</span>
                        </div>
                    </TabsTrigger>
                </TabsList>

                <!-- Personal Info -->
                <TabsContent value="personal" class="mt-6">
                    <Card>
                        <CardHeader>
                            <CardTitle>Personal Information</CardTitle>
                            <CardDescription
                                >Your basic details</CardDescription
                            >
                        </CardHeader>
                        <CardContent
                            class="grid max-h-[400px] gap-4 overflow-y-auto sm:grid-cols-2"
                        >
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                <!-- READ MODE -->

                                <div>
                                    <p class="mb-1.5 text-xs text-gray-500">
                                        First Name
                                    </p>
                                    <p class="font-medium">
                                        {{ props.user.employee.first_name }}
                                    </p>
                                </div>
                                <div>
                                    <p class="mb-1.5 text-xs text-gray-500">
                                        Middle Name
                                    </p>
                                    <p class="font-medium">
                                        {{ props.user.employee.middle_name }}
                                    </p>
                                </div>
                                <div>
                                    <p class="mb-1.5 text-xs text-gray-500">
                                        Last Name
                                    </p>
                                    <p class="font-medium">
                                        {{ props.user.employee.last_name }}
                                    </p>
                                </div>
                                <div>
                                    <p class="mb-1.5 text-xs text-gray-500">
                                        Birthdate
                                    </p>
                                    <p class="font-medium">
                                        {{ props.user.employee.first_name }}
                                    </p>
                                </div>
                                <div>
                                    <p class="mb-1.5 text-xs text-gray-500">
                                        Age
                                    </p>
                                    <p class="font-medium">
                                        {{ props.user.employee.age }}
                                    </p>
                                </div>
                                <div>
                                    <p class="mb-1.5 text-xs text-gray-500">
                                        Address
                                    </p>
                                    <p class="font-medium">
                                        {{ props.user.employee.address }}
                                    </p>
                                </div>
                                <div>
                                    <p class="mb-1.5 text-xs text-gray-500">
                                        Civil Status
                                    </p>
                                    <p class="font-medium">
                                        {{ props.user.employee.civil_status }}
                                    </p>
                                </div>
                                <div>
                                    <p class="mb-1.5 text-xs text-gray-500">
                                        Blood Type
                                    </p>
                                    <p class="font-medium">
                                        {{ props.user.employee.blood_type }}
                                    </p>
                                </div>
                                <div>
                                    <p class="mb-1.5 text-xs text-gray-500">
                                        Height (cm)
                                    </p>
                                    <p class="font-medium">
                                        {{ props.user.employee.height }}
                                    </p>
                                </div>
                                <div>
                                    <p class="mb-1.5 text-xs text-gray-500">
                                        Weight (kg)
                                    </p>
                                    <p class="font-medium">
                                        {{ props.user.employee.weight }}
                                    </p>
                                </div>
                                <div>
                                    <p class="mb-1.5 text-xs text-gray-500">
                                        Gender
                                    </p>
                                    <p class="font-medium">
                                        {{ props.user.employee.gender }}
                                    </p>
                                </div>
                                <div>
                                    <p class="mb-1.5 text-xs text-gray-500">
                                        Email
                                    </p>
                                    <p class="font-medium">
                                        {{ props.user.employee.email }}
                                    </p>
                                </div>
                                <div>
                                    <p class="mb-1.5 text-xs text-gray-500">
                                        Religion
                                    </p>
                                    <p class="font-medium">
                                        {{ props.user.employee.religion }}
                                    </p>
                                </div>
                                <div>
                                    <p class="mb-1.5 text-xs text-gray-500">
                                        Contact Number
                                    </p>
                                    <p class="font-medium">
                                        {{ props.user.employee.contact_number }}
                                    </p>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </TabsContent>

                <!-- Job Info -->
                <TabsContent value="position" class="mt-6">
                    <Card>
                        <CardHeader>
                            <CardTitle>Position Information</CardTitle>
                            <CardDescription
                                >Your employment details</CardDescription
                            >
                        </CardHeader>
                        <CardContent class="grid gap-4 sm:grid-cols-2">
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                <!-- READ MODE -->

                                <div>
                                    <p class="mb-1.5 text-xs text-gray-500">
                                        Position
                                    </p>
                                    <p class="font-medium">
                                        {{
                                            props.user.employee.position
                                                .name
                                        }}
                                    </p>
                                </div>
                                <div>
                                    <p class="mb-1.5 text-xs text-gray-500">
                                        Shift
                                    </p>
                                    <p class="font-medium">
                                        {{
                                            props.user.employee.shift.name
                                        }}
                                    </p>
                                </div>
                                <!-- <div>
                                    <p class="mb-1.5 text-xs text-gray-500">
                                        Department/s
                                    </p>
                                    <div class="flex flex-wrap gap-1.5">
                                        <Badge
                                            v-if="
                                                !props.user.employee.departments
                                                    ?.length
                                            "
                                            class="border bg-gray-100 text-xs"
                                            >N/A</Badge
                                        >
                                        <Badge
                                            v-for="dept in props.user.employee
                                                .departments"
                                            :key="dept.id"
                                            class="border bg-gray-100 text-xs text-gray-500"
                                        >
                                            {{ dept.department_name }}
                                        </Badge>
                                    </div>
                                </div> -->
                               
                                <div>
                                    <p class="mb-1.5 text-xs text-gray-500">
                                        Hire Date
                                    </p>
                                    <p class="font-medium">
                                        {{ props.user.employee.hire_date }}
                                    </p>
                                </div>
                               
                                <div>
                                    <p class="mb-1.5 text-xs text-gray-500">
                                        Salary
                                    </p>
                                    <p class="font-medium">
                                        {{ props.user.employee.salary }}
                                    </p>
                                </div>
                                <div>
                                    <p class="mb-1.5 text-xs text-gray-500">
                                        Status
                                    </p>
                                    <Badge
                                        class="flex w-fit items-center gap-2 border bg-gray-100 text-xs text-gray-500"
                                    >
                                        <span
                                            class="h-2 w-2 rounded-full"
                                            :class="{
                                                'bg-green-500':
                                                    props.user.employee
                                                        .status === 'Active',
                                                'bg-red-500':
                                                    props.user.employee
                                                        .status ===
                                                    'Terminated',
                                                'bg-yellow-400':
                                                    props.user.employee
                                                        .status === 'InActive',
                                            }"
                                        />
                                        {{ props.user.employee.status }}
                                    </Badge>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </TabsContent>

                <!-- Time Off -->
                <TabsContent value="assets" class="mt-6">
                    <Card>
                        <CardHeader>
                            <CardTitle>Assets</CardTitle>
                            <CardDescription
                                >List of Equipment/s asssigned</CardDescription
                            >
                        </CardHeader>
                        <CardContent>
                            <p class="text-sm text-muted-foreground">
                                No assets assigned.
                            </p>
                        </CardContent>
                    </Card>
                </TabsContent>

                <!-- PLACEHOLDERS -->
                <TabsContent value="training" class="pt-6">
                    <Card>
                        <CardHeader>
                            <CardTitle>Training</CardTitle>
                            <CardDescription>Coming soon</CardDescription>
                        </CardHeader>
                    </Card>
                </TabsContent>

                <TabsContent value="benefits" class="pt-6">
                    <Card>
                        <CardHeader>
                            <CardTitle>Benefits</CardTitle>
                            <CardDescription>Coming soon</CardDescription>
                        </CardHeader>
                    </Card>
                </TabsContent>
            </Tabs>
        </div>
    </AppLayout>
</template>
