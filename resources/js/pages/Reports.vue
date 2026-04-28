<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { reports } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';

import { Button } from '@/components/ui/button';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import {
    BadgePlus,
    BarChart2,
    ClipboardList,
    FileCheck,
    FileText,
    Users,
} from 'lucide-vue-next';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Reports', href: reports().url },
];

// Define tabs array with label, value, and icon
const tabs = [
    { label: 'Dashboard', value: 'dashboard', icon: BarChart2 },
    { label: 'Standard Reports', value: 'standard', icon: FileText },
    { label: 'Benchmarks', value: 'benchmarks', icon: ClipboardList },
    { label: 'Custom Reports', value: 'custom', icon: FileText },
    { label: 'New Custom Reports', value: 'newcustom', icon: FileCheck },
    { label: 'Signed Documents', value: 'signed', icon: Users },
];
</script>

<template>
    <Head title="Reports" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 p-6">
            <Tabs default-value="dashboard" class="w-full">
                <!-- Tabs Header: Button on Left, Tabs on Right -->
                <div class="mb-4 flex items-center justify-between">
                    <!-- Left Button -->
                    <Button
                        variant="outline"
                        size="sm"
                        class="flex items-center gap-2 bg-gradient-to-r from-[#349083] to-[#e3ea4e] text-white"
                    >
                        <BadgePlus class="h-4 w-4" />
                        Add Report
                    </Button>

                    <!-- Right Tabs -->
                    <TabsList class="flex space-x-2 overflow-x-auto">
                        <TabsTrigger
                            v-for="tab in tabs"
                            :key="tab.value"
                            :value="tab.value"
                            class="rounded-md px-3 py-2 whitespace-nowrap"
                        >
                            <div class="flex items-center gap-2">
                                <component :is="tab.icon" class="h-4 w-4" />
                                <span>{{ tab.label }}</span>
                            </div>
                        </TabsTrigger>
                    </TabsList>
                </div>

                <!-- Tabs Content -->
                <TabsContent
                    v-for="tab in tabs"
                    :key="tab.value"
                    :value="tab.value"
                    class="mt-4"
                >
                </TabsContent>
            </Tabs>
        </div>
    </AppLayout>
</template>
