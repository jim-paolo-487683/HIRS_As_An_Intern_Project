<script setup lang="ts">
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import Input from '@/components/ui/input/Input.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';

// Import your chart components
import { AreaChart } from '@/components/ui/chart-area';
import { DonutChart } from '@/components/ui/chart-donut';
import { LineChart } from '@/components/ui/chart-line';
import { usePage } from '@inertiajs/vue3';

console.log("Organizations data:", usePage().props);
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];

const data = [
    {
        name: 'Jan',
        total: Math.floor(Math.random() * 2000) + 500,
        predicted: Math.floor(Math.random() * 2000) + 500,
    },
    {
        name: 'Feb',
        total: Math.floor(Math.random() * 2000) + 500,
        predicted: Math.floor(Math.random() * 2000) + 500,
    },
    {
        name: 'Mar',
        total: Math.floor(Math.random() * 2000) + 500,
        predicted: Math.floor(Math.random() * 2000) + 500,
    },
    {
        name: 'Apr',
        total: Math.floor(Math.random() * 2000) + 500,
        predicted: Math.floor(Math.random() * 2000) + 500,
    },
    {
        name: 'May',
        total: Math.floor(Math.random() * 2000) + 500,
        predicted: Math.floor(Math.random() * 2000) + 500,
    },
    {
        name: 'Jun',
        total: Math.floor(Math.random() * 2000) + 500,
        predicted: Math.floor(Math.random() * 2000) + 500,
    },
];

const dataline = [
    {
        year: 1970,
        'Export Growth Rate': 2.04,
        'Import Growth Rate': 1.53,
    },
    {
        year: 1971,
        'Export Growth Rate': 1.96,
        'Import Growth Rate': 1.58,
    },
    {
        year: 1972,
        'Export Growth Rate': 1.96,
        'Import Growth Rate': 1.61,
    },
    {
        year: 1973,
        'Export Growth Rate': 1.93,
        'Import Growth Rate': 1.61,
    },
    {
        year: 1974,
        'Export Growth Rate': 1.88,
        'Import Growth Rate': 1.67,
    },
    {
        year: 1975,
        'Export Growth Rate': 1.79,
        'Import Growth Rate': 1.64,
    },
    {
        year: 1976,
        'Export Growth Rate': 1.77,
        'Import Growth Rate': 1.62,
    },
    {
        year: 1977,
        'Export Growth Rate': 1.74,
        'Import Growth Rate': 1.69,
    },
    {
        year: 1978,
        'Export Growth Rate': 1.74,
        'Import Growth Rate': 1.7,
    },
    {
        year: 1979,
        'Export Growth Rate': 1.77,
        'Import Growth Rate': 1.67,
    },
    {
        year: 1980,
        'Export Growth Rate': 1.79,
        'Import Growth Rate': 1.7,
    },
    {
        year: 1981,
        'Export Growth Rate': 1.81,
        'Import Growth Rate': 1.72,
    },
    {
        year: 1982,
        'Export Growth Rate': 1.84,
        'Import Growth Rate': 1.73,
    },
    {
        year: 1983,
        'Export Growth Rate': 1.77,
        'Import Growth Rate': 1.73,
    },
    {
        year: 1984,
        'Export Growth Rate': 1.78,
        'Import Growth Rate': 1.78,
    },
    {
        year: 1985,
        'Export Growth Rate': 1.78,
        'Import Growth Rate': 1.81,
    },
    {
        year: 1986,
        'Export Growth Rate': 1.82,
        'Import Growth Rate': 1.89,
    },
    {
        year: 1987,
        'Export Growth Rate': 1.82,
        'Import Growth Rate': 1.91,
    },
    {
        year: 1988,
        'Export Growth Rate': 1.77,
        'Import Growth Rate': 1.94,
    },
    {
        year: 1989,
        'Export Growth Rate': 1.76,
        'Import Growth Rate': 1.94,
    },
    {
        year: 1990,
        'Export Growth Rate': 1.75,
        'Import Growth Rate': 1.97,
    },
    {
        year: 1991,
        'Export Growth Rate': 1.62,
        'Import Growth Rate': 1.99,
    },
    {
        year: 1992,
        'Export Growth Rate': 1.56,
        'Import Growth Rate': 2.12,
    },
    {
        year: 1993,
        'Export Growth Rate': 1.5,
        'Import Growth Rate': 2.13,
    },
    {
        year: 1994,
        'Export Growth Rate': 1.46,
        'Import Growth Rate': 2.15,
    },
    {
        year: 1995,
        'Export Growth Rate': 1.43,
        'Import Growth Rate': 2.17,
    },
    {
        year: 1996,
        'Export Growth Rate': 1.4,
        'Import Growth Rate': 2.2,
    },
    {
        year: 1997,
        'Export Growth Rate': 1.37,
        'Import Growth Rate': 2.15,
    },
    {
        year: 1998,
        'Export Growth Rate': 1.34,
        'Import Growth Rate': 2.07,
    },
    {
        year: 1999,
        'Export Growth Rate': 1.32,
        'Import Growth Rate': 2.05,
    },
    {
        year: 2000,
        'Export Growth Rate': 1.33,
        'Import Growth Rate': 2.07,
    },
    {
        year: 2001,
        'Export Growth Rate': 1.31,
        'Import Growth Rate': 2.08,
    },
    {
        year: 2002,
        'Export Growth Rate': 1.29,
        'Import Growth Rate': 2.1,
    },
    {
        year: 2003,
        'Export Growth Rate': 1.27,
        'Import Growth Rate': 2.15,
    },
    {
        year: 2004,
        'Export Growth Rate': 1.27,
        'Import Growth Rate': 2.21,
    },
    {
        year: 2005,
        'Export Growth Rate': 1.26,
        'Import Growth Rate': 2.23,
    },
    {
        year: 2006,
        'Export Growth Rate': 1.26,
        'Import Growth Rate': 2.29,
    },
    {
        year: 2007,
        'Export Growth Rate': 1.27,
        'Import Growth Rate': 2.34,
    },
    {
        year: 2008,
        'Export Growth Rate': 1.26,
        'Import Growth Rate': 2.36,
    },
    {
        year: 2009,
        'Export Growth Rate': 1.26,
        'Import Growth Rate': 2.36,
    },
    {
        year: 2010,
        'Export Growth Rate': 1.25,
        'Import Growth Rate': 2.35,
    },
    {
        year: 2011,
        'Export Growth Rate': 1.24,
        'Import Growth Rate': 2.34,
    },
    {
        year: 2012,
        'Export Growth Rate': 1.25,
        'Import Growth Rate': 2.39,
    },
    {
        year: 2013,
        'Export Growth Rate': 1.22,
        'Import Growth Rate': 2.3,
    },
    {
        year: 2014,
        'Export Growth Rate': 1.2,
        'Import Growth Rate': 2.35,
    },
    {
        year: 2015,
        'Export Growth Rate': 1.17,
        'Import Growth Rate': 2.39,
    },
    {
        year: 2016,
        'Export Growth Rate': 1.16,
        'Import Growth Rate': 2.41,
    },
    {
        year: 2017,
        'Export Growth Rate': 1.13,
        'Import Growth Rate': 2.44,
    },
    {
        year: 2018,
        'Export Growth Rate': 1.07,
        'Import Growth Rate': 2.45,
    },
    {
        year: 2019,
        'Export Growth Rate': 1.03,
        'Import Growth Rate': 2.47,
    },
    {
        year: 2020,
        'Export Growth Rate': 0.92,
        'Import Growth Rate': 2.48,
    },
    {
        year: 2021,
        'Export Growth Rate': 0.82,
        'Import Growth Rate': 2.51,
    },
];
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
          <motion.div
                    :initial="{ opacity: 0, x: -70 }"
                    :animate="{ opacity: 4, x: 0 }"
                    :transition="{ duration: 0.7, ease: 'easeOut' }"
                >
        <div class="flex flex-col gap-6 p-6">
            <!-- 🔍 Search Bar -->
            <div
                class="flex flex-col items-center justify-between gap-4 md:flex-row"
            >
                <h1
                    class="text-2xl font-semibold tracking-tight text-foreground"
                >
                    Welcome to [companyname] Dashboard
                </h1>
                <div class="flex w-full items-center gap-2 md:w-auto">
                    <Input
                        type="text"
                        placeholder="Search employee or department..."
                        class="w-full md:w-64"
                    />
                    <Button
                        variant="default"
                        class="bg-gradient-to-r from-[#349083] to-[#e3ea4e]"
                        >Search</Button
                    >
                </div>
            </div>

            <!-- 📊 Overview Cards -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <Card>
                    <CardHeader>
                        <CardTitle>Total Employees</CardTitle>
                        <CardDescription
                            >Active employees this month</CardDescription
                        >
                    </CardHeader>
                    <CardContent
                        class="text-3xl font-semibold text-emerald-600"
                    >
                        245
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Attendance Rate</CardTitle>
                        <CardDescription>Compared to last week</CardDescription>
                    </CardHeader>
                    <CardContent class="text-3xl font-semibold text-blue-600">
                        96%
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Open Positions</CardTitle>
                        <CardDescription>HR Careers portal</CardDescription>
                    </CardHeader>
                    <CardContent class="text-3xl font-semibold text-amber-500">
                        8
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Pending Requests</CardTitle>
                        <CardDescription
                            >Approvals and leave requests</CardDescription
                        >
                    </CardHeader>
                    <CardContent class="text-3xl font-semibold text-rose-600">
                        12
                    </CardContent>
                </Card>
            </div>

            <!-- 📈 Analytics Section -->
            <div class="grid gap-6 md:grid-cols-2">
                <!-- Donut Chart -->
                <Card class="h-100">
                    <CardHeader>
                        <CardTitle>Attendance Overview</CardTitle>
                        <CardDescription
                            >Employee attendance distribution</CardDescription
                        >
                    </CardHeader>
                    <CardContent class="flex items-center justify-center">
                        <DonutChart
                            index="name"
                            :category="'total'"
                            :data="data"
                            :colors="[
                                '#059669',
                                '#6ee7b7',
                                '#6b7280',
                                '#e5e7eb',
                                '#f9fafb',
                                '#a3a3a3',
                            ]"
                        />
                    </CardContent>
                </Card>

                <!-- Bar Chart -->
                <Card class="h-100">
                    <CardHeader>
                        <CardTitle>Attendance Overview</CardTitle>
                        <CardDescription
                            >Employee attendance distribution</CardDescription
                        >
                    </CardHeader>
                    <CardContent class="flex items-center justify-center">
                        <DonutChart
                            index="name"
                            :category="'total'"
                            :data="data"
                            :colors="[
                                '#059669',
                                '#6ee7b7',
                                '#6b7280',
                                '#e5e7eb',
                                '#f9fafb',
                                '#a3a3a3',
                            ]"
                        />
                    </CardContent>
                </Card>

                <Card class="h-120">
                    <CardHeader>
                        <CardTitle>Weekly Attendance</CardTitle>
                        <CardDescription
                            >Daily attendance trends</CardDescription
                        >
                    </CardHeader>
                    <CardContent class="flex h-full">
                        <AreaChart
                            :data="data"
                            :colors="['#ffffff', '#10B981']"
                            index="name"
                            :categories="['total', 'predicted']"
                        />
                    </CardContent>
                </Card>

                <Card class="h-120">
                    <CardHeader>
                        <CardTitle>Weekly Attendance</CardTitle>
                        <CardDescription
                            >Daily attendance trends</CardDescription
                        >
                    </CardHeader>
                    <CardContent class="flex h-full">
                        <LineChart
                            :data="dataline"
                            :colors="['#ffffff', '#10B981']"
                            index="year"
                            :categories="[
                                'Export Growth Rate',
                                'Import Growth Rate',
                            ]"
                            :y-formatter="
                                (tick, i) => {
                                    return typeof tick === 'number'
                                        ? `$ ${new Intl.NumberFormat('us').format(tick).toString()}`
                                        : '';
                                }
                            "
                            :show-y-axis="false"
                            :show-x-axis="true"
                        />
                    </CardContent>
                </Card>
            </div>
        </div>
         </motion.div>
    </AppLayout>
</template>
