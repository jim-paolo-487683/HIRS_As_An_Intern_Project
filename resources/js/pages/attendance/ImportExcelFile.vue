<script setup lang="ts">
import BaseTable from '@/components/BaseTable.vue';
import Button from '@/components/ui/button/Button.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Tabs, TabsContent } from '@/components/ui/tabs';
import AppLayout from '@/layouts/AppLayout.vue';
import { attendance, import_excel, generate_dates, store_employee_time_logs } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, PropType, ref, watch } from 'vue';
const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Attendance', href: attendance().url },
];

const form = useForm({
    excel_file: null,
});

const import_file = () => {
    form.post(import_excel.url(),{
        forceFormData: true
    });
}

</script>

<template>
    <Head title="Attendance" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 p-6">
            <Tabs class="w-full" default-value="dates">
                <div
                    class="flex flex-col items-center justify-between gap-2.5 overflow-x-auto whitespace-nowrap md:flex-row md:gap-0"
                >
                    <Link> </Link>
                </div>

                <div
                    class="sticky top-0 z-20 flex flex-col gap-6 rounded-xl border border-sidebar-border/70 bg-white p-6 shadow-md md:flex-row md:items-center md:justify-between dark:bg-gray-800"
                >
                    <div class="flex items-center gap-4">
                        <div
                            class="flex h-20 w-20 items-center justify-center rounded-full bg-black text-3xl font-semibold text-white"
                        >
                            
                        </div>
                        <div class="flex flex-col">
                            <h2 class="text-2xl font-semibold">
                                
                            </h2>
                            <p class="text-sm text-muted-foreground">
                                Software Engineer
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-10 mb-6 flex gap-16">
                    <div class="mt-6 space-y-4">
                        <div class="w-full">
                            <div
                                class="overflow-hidden rounded-2xl border bg-card p-5 shadow-md transition-shadow duration-300 hover:shadow-lg"
                            >
                                <div class="mb-1">
                                    <span
                                        class="truncate text-base font-semibold text-foreground"
                                    >
                                        Previous Attendance
                                    </span>
                                </div>

                                <div class="flex items-center">
                                    
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 max-w-46">
                            <Label class="my-2">Start Date</Label>
                            <Input
                                type="file"
                                required
                                @change="form.excel_file = $event.target.files[0]"
                            />
                        </div> 
                    </div>
                    <div class="w-full">
                        <div
                            class="overflow-hidden rounded-2xl border shadow-md transition-shadow duration-300 hover:shadow-lg"
                        >
                            <!-- Header -->
                            <div
                                class="flex items-start justify-between gap-4 px-8 py-6"
                            >
                                <div class="flex-1">
                                    <h2
                                        class="text-2xl font-semibold sm:text-3xl"
                                    >
                                    </h2>
                                    <h3 class="mt-1 text-sm font-semibold">
                                        Schedule:
                                        <span class="font-medium"> </span>
                                    </h3>
                                    <table
                                        class="mt-2 w-full border border-gray-200 text-sm"
                                    >
                                        <thead class="bg-gray-100">
                                            <tr>
                                                <th class="px-2 py-1 text-left">
                                                    Day
                                                </th>
                                                <th class="px-2 py-1 text-left">
                                                    AM Time In
                                                </th>
                                                <th class="px-2 py-1 text-left">
                                                    AM Time Out
                                                </th>
                                                <th class="px-2 py-1 text-left">
                                                    PM Time In
                                                </th>
                                                <th class="px-2 py-1 text-left">
                                                    PM Time Out
                                                </th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-2 flex justify-between">
                    <Button
                        variant="outline"
                        type="button"
                        class="flex items-center gap-2 bg-gradient-to-r from-[#349083] to-[#e3ea4e] text-white"
                        @click="import_file"
                    >
                        Process
                    </Button>
                </div>

                <!-- <div class="mt-2">
                    <Button
                        variant="outline"
                        class="flex items-center gap-2 bg-gradient-to-r from-[#349083] to-[#e3ea4e] text-white"
                        @click="save_attendance"
                    >
                    Save Attendance
                    </Button>
                </div> -->
                <TabsContent value="dates" class="mt-4">
                    <div>
                        
                    </div>
                </TabsContent>
            </Tabs>
        </div>
    </AppLayout>
</template>