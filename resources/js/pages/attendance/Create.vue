<script setup lang="ts">
import BaseTable from '@/components/BaseTable.vue';
import Button from '@/components/ui/button/Button.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Tabs, TabsContent } from '@/components/ui/tabs';
import AppLayout from '@/layouts/AppLayout.vue';
import { attendance, generate_dates, store_employee_time_logs } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, PropType, ref, watch } from 'vue';
const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Attendance', href: attendance().url },
];

interface Dates {
    date: Date;
    day_of_week: string;
    on_leave: boolean;
    type_of_leave: string;
    required_am_time_in: string;
    required_am_time_out: string;
    required_pm_time_in: string;
    required_pm_time_out: string;
    break_minutes: number;
    grace_period_minutes: number;
    required_hours_per_day: number;
    is_rest_day: boolean;
    is_flexi: boolean;
    flexi_time_from: string;
    flexi_time_to: string;
    cross_midnight: boolean;
}

interface Employee {
    uuid: string;
    first_name: string;
    middle_name: string;
    last_name: string;
}

interface ShiftSchedules {
    day_of_week: number;
    required_am_time_in: string;
    required_am_time_out: string;
    required_pm_time_in: string;
    required_pm_time_out: string;
    break_minutes: number;
    grace_period_minutes: number;
    required_hours_per_day: number;
    is_rest_day: boolean;
    is_flexi: boolean;
    flexi_time_from: string;
    flexi_time_to: string;
    cross_midnight: boolean;
}

interface EmployeeShift {
    shift: {
        shift_name: string;
        shift_schedules: ShiftSchedules[];
    };
}

interface EmployeeLatestTimeLog {
    uuid: string;
    employee_uuid: string;
    date: string;
    day_of_week: number; // 1 (Monday) to 0 (Sunday)
    on_leave: boolean;
    type_of_leave: string | null;

    // Required Scheduled Times (HH:MM:SS format or null)
    required_am_time_in: string | null;
    required_am_time_out: string | null;
    required_pm_time_in: string | null;
    required_pm_time_out: string | null;

    break_minutes: number;
    grace_period_minutes: number;
    required_hours_per_day: number;

    is_rest_day: boolean;
    is_flexi: boolean;
    flexi_time_from: string | null;
    flexi_time_to: string | null;
    cross_midnight: boolean;

    // Actual Clock Times (HH:MM:SS format or null)
    am_time_in: string | null;
    am_time_out: string | null;
    pm_time_in: string | null;
    pm_time_out: string | null;
}

interface EmployeeLatestTimeLogBatch {
    uuid: string;
    employee_uuid: string;
    date: string;
    day_of_week: number; // 1 (Monday) to 0 (Sunday)
    on_leave: boolean;
    type_of_leave: string | null;

    // Required Scheduled Times (HH:MM:SS format or null)
    required_am_time_in: string | null;
    required_am_time_out: string | null;
    required_pm_time_in: string | null;
    required_pm_time_out: string | null;

    break_minutes: number;
    grace_period_minutes: number;
    required_hours_per_day: number;

    is_rest_day: boolean;
    is_flexi: boolean;
    flexi_time_from: string | null;
    flexi_time_to: string | null;
    cross_midnight: boolean;

    // Actual Clock Times (HH:MM:SS format or null)
    am_time_in: string | null;
    am_time_out: string | null;
    pm_time_in: string | null;
    pm_time_out: string | null;
}

interface BatchDate {
    date: string;
}

const props = defineProps({
    dates: {
        type: Array as PropType<Dates[]>,
        default: () => [],
    },
    employee: {
        type: Object as PropType<Employee>,
        default: () => ({
            uuid: '',
            first_name: '',
            middle_name: '',
            last_name: '',
        }),
    },
    employee_shift: {
        type: Object as PropType<EmployeeShift>,
        default: () => ({}),
    },
    employee_latest_time_log: {
        type: Object as PropType<EmployeeLatestTimeLog>,
        default: null,
    },
    employee_latest_time_log_batch: {
        type: Array as PropType<EmployeeLatestTimeLogBatch[]>,
        default: () => [],
    },
});

const latest_batch_dates = computed(() =>
    props.employee_latest_time_log_batch
        ? props.employee_latest_time_log_batch.map((b) => b.date)
        : [],
);

// console.log(latest_batch_dates.value);

// console.log(`employee_latest_time_log_batch ${props.employee_latest_time_log_batch}`);
// console.log(props.employee_latest_time_log_batch);

const errors_from_backend = computed(() => usePage().props.errors);

// console.log(props.employee_latest_time_log.cross_midnight);
// console.log(props.employee_latest_time_log);

// const date: Date = new Date(props.employee_latest_time_log.date);
// console.log(date);

// const attendance_data = ref(
//     props.dates.map((d) => ({
//         ...d,
//         time_in: '',
//         time_out: '',
//     })),
// );

// console.log(props.employee_latest_time_log.date);

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// const startDate = computed(() => {
//     const log = props.employee_latest_time_log;

//     // fallback if null
//     if (!log) {
//         return formatYMD(new Date());
//     }

//     if (log.cross_midnight) {
//         return log.date;
//     }

//     const d = new Date(log.date);
//     d.setDate(d.getDate() + 1);

//     return formatYMD(d);
// });
///////////////////////////////////////////////////////////////////////////////////////////////////////////
const formatYMD = (date: Date) =>
    `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;

// const d = new Date(props.employee_latest_time_log.date);
// d.setDate(d.getDate() + 1);

const startDate = computed<string | null>(() => {
    const log = props.employee_latest_time_log;

    // If no latest time log → no start date
    if (!log) {
        return null; // or '' if your backend expects a string
    }

    if (log.cross_midnight) {
        return log.date;
    }

    const d = new Date(log.date);
    d.setDate(d.getDate() + 1);

    return formatYMD(d);
});

const form = useForm({
    uuid: props.employee.uuid,
    first_name: props.employee.first_name,
    middle_name: props.employee.middle_name,
    last_name: props.employee.last_name,
    // start_date: props.employee_latest_time_log.cross_midnight
    //     ? props.employee_latest_time_log.date
    //     : formatYMD(d),
    start_date: startDate.value,
    number_of_days: '',
});
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

// const form = useForm({
//     uuid: props.employee.uuid,
//     first_name: props.employee.first_name,
//     middle_name: props.employee.middle_name,
//     last_name: props.employee.last_name,
//     start_date: '',
//     number_of_days: '',
// });

// reactive variable for frontend validation error
// const errors = ref({
//     start_date: '',
//     number_of_days: '',
//     save_attendance: '',
//     invalid_date: '',
// });

// const valid = ref({
//     required_start_date: props.employee_latest_time_log.date,
//     cross_midnight: props.employee_latest_time_log.cross_midnight,
// });

// Generate dates function and field validation
const generate = () => {
    // // Reset errors
    // errors.value.start_date = '';
    // errors.value.number_of_days = '';
    // errors.value.invalid_date = '';

    // // Validation
    // if (!form.start_date) {
    //     errors.value.start_date = 'Start date is required';
    // }

    // if (
    //     valid.value.cross_midnight &&
    //     new Date(form.start_date).getTime() ===
    //         new Date(valid.value.required_start_date).getTime()
    // ) {
    //     errors.value.invalid_date = `Date must be ${valid.value.required_start_date} onwards`;
    // }

    // if (!form.number_of_days) {
    //     errors.value.number_of_days = 'Number of days is required';
    // } else if (Number(form.number_of_days) < 0) {
    //     errors.value.number_of_days = 'Number of days must be greated that 0';
    // }

    // console.log(errors.value.invalid_date);
    // console.log(`Start date ${new Date(form.start_date).getTime()}`);
    // console.log(
    //     `Required start date ${new Date(valid.value.required_start_date).getTime()}`,
    // );

    // if (
    //     errors.value.start_date ||
    //     errors.value.number_of_days
    // )
    //     return;

    router.get(
        generate_dates().url,
        {
            uuid: form.uuid,
            first_name: props.employee.first_name,
            middle_name: props.employee.middle_name,
            last_name: props.employee.last_name,
            start_date: form.start_date,
            number_of_days: form.number_of_days,
        },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['dates', 'employee_latest_time_log'],
            onSuccess: () => {
                // console.log('employee_latest_time_log:', props.employee_latest_time_log);
                // console.log('previous_time_log:', previous_time_log.value);
                // console.log('am_time_out:', previous_time_log.value?.am_time_out);
            },
        },
    );
};

// Explicitly type the ref
interface AttendanceData extends Dates {
    employee_uuid: string;
    am_time_in: string | null;
    am_time_out: string | null;
    pm_time_in: string | null;
    pm_time_out: string | null;
}

// Use watcher for race condition prop.dates is not available untill the generate button is clicked
// watch(
//     () => props.dates,
//     (newVal) => {
//         if (!newVal) return;
//         attendance_data.value = newVal.map((d) => ({
//             ...d,
//             employee_uuid: props.employee.uuid,
//             am_time_in: null,
//             am_time_out: null,
//             pm_time_in: null,
//             pm_time_out: null,
//         }));
//     },
//     { immediate: true }, // runs on first render safely
// );

// watch(
//     () => props.employee_latest_time_log,
//     (newVal) => {
//         if (!newVal) return;
//         previous_time_log.value = {
//             ...newVal,
//             am_time_in: newVal.am_time_in ? newVal.am_time_in.slice(0, 5) : null,
//             am_time_out: newVal.am_time_out ? newVal.am_time_out.slice(0, 5) : null,
//             pm_time_in: newVal.pm_time_in ? newVal.pm_time_in.slice(0, 5) : null,
//             pm_time_out: newVal.pm_time_out ? newVal.pm_time_out.slice(0, 5) : null,
//         };
//     },
//     { immediate: true }
// );



const previous_time_log = ref<EmployeeLatestTimeLog | null>(null);

console.log(previous_time_log.value);
// First, watch for employee_latest_time_log and convert time format
watch(
    () => props.employee_latest_time_log,
    (new_val) => {
        if (!new_val) return;
        previous_time_log.value = {
            ...new_val,
            am_time_in: new_val.am_time_in
                ? new_val.am_time_in.slice(0, 5)
                : null,
            am_time_out: new_val.am_time_out
                ? new_val.am_time_out.slice(0, 5)
                : null,
            pm_time_in: new_val.pm_time_in
                ? new_val.pm_time_in.slice(0, 5)
                : null,
            pm_time_out: new_val.pm_time_out
                ? new_val.pm_time_out.slice(0, 5)
                : null,
        };
    },
    { immediate: true },
);

const attendance_data = ref<AttendanceData[]>([]);

// Then, watch for dates changes and build attendance_data
watch(
    [() => props.dates, () => previous_time_log.value],
    ([new_dates, prev_log]) => {
        if (!new_dates || new_dates.length === 0) return;

        attendance_data.value = new_dates.map((d, index) => {
            const is_first_row = index === 0;
            const is_last_row = index === new_dates.length - 1;

            return {
                ...d,
                employee_uuid: props.employee.uuid,
                // If cross_midnight and first row, use previous time log values
                am_time_in: null,
                am_time_out:
                    d.cross_midnight && is_first_row
                        ? prev_log?.am_time_out || null
                        : null,
                pm_time_in: null,
                pm_time_out:
                    d.cross_midnight && is_first_row
                        ? prev_log?.pm_time_out || null
                        : null,
            };
        });
    },
    { immediate: true },
);

const save_attendance = () => {
    // errors.value.save_attendance = '';

    // // if(){

    // // }
    // Convert day of week in to integer representation
    const payload = attendance_data.value.map((item) => ({
        ...item,
        day_of_week: dayToNumber(item.day_of_week),
    }));
    router.post(store_employee_time_logs().url, {
        attendance: payload,
    });
    console.log(attendance_data.value);
};

const dayNumberToName = (num: number): string => {
    const map: Record<number, string> = {
        0: 'Sunday',
        1: 'Monday',
        2: 'Tuesday',
        3: 'Wednesday',
        4: 'Thursday',
        5: 'Friday',
        6: 'Saturday',
    };

    return map[num];
};

const dayToNumber = (day: string): number => {
    const map: Record<string, number> = {
        sunday: 0,
        monday: 1,
        tuesday: 2,
        wednesday: 3,
        thursday: 4,
        friday: 5,
        saturday: 6,
    };

    return map[day.toLowerCase()] ?? null;
};

const formatTo12Hour = (time: string | null) => {
    if (!time) return null;

    // Ensure we handle “HH:MM:SS” or “HH:MM”
    const [hourStr, minuteStr] = time.split(':');
    let hour = parseInt(hourStr);
    const minutes = minuteStr;

    const ampm = hour >= 12 ? 'PM' : 'AM';
    hour = hour % 12 || 12;

    return `${hour}:${minutes} ${ampm}`;
};

// Helpers
const is_first_row = (row: AttendanceData) => attendance_data.value[0] === row;

const is_last_row = (row: AttendanceData) =>
    attendance_data.value[attendance_data.value.length - 1] === row;

// Disable rules based on cross_midnight
const disable_time_in = (row: AttendanceData) =>
    row.cross_midnight && is_last_row(row);

const disable_time_out = (row: AttendanceData) =>
    row.cross_midnight && is_first_row(row);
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
                            {{
                                props.employee.first_name[0] +
                                props.employee.last_name[0]
                            }}
                        </div>
                        <div class="flex flex-col">
                            <h2 class="text-2xl font-semibold">
                                {{
                                    props.employee.first_name +
                                    ' ' +
                                    props.employee.middle_name +
                                    ' ' +
                                    props.employee.last_name
                                }}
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
                                    <p
                                        v-if="latest_batch_dates.length"
                                        class="text-xs font-semibold tracking-tight text-muted-foreground uppercase"
                                    >
                                        {{ latest_batch_dates[0] }}
                                        <span
                                            class="mx-1.5 font-normal text-muted-foreground/40"
                                            >—</span
                                        >
                                        {{ latest_batch_dates.at(-1) }}
                                    </p>

                                    <p
                                        v-else
                                        class="text-sm text-muted-foreground italic"
                                    >
                                        No date available
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 max-w-46">
                            <Label class="my-2">Start Date</Label>
                            <Input
                                v-model="form.start_date"
                                type="date"
                                placeholder="Enter Date"
                                required
                            />
                            <p
                                v-if="errors_from_backend.start_date"
                                class="mt-1 text-sm text-red-500"
                            >
                                {{ errors_from_backend.start_date }}
                            </p>
                        </div>

                        <div class="mt-4 max-w-46">
                            <Label class="my-2">Number of days</Label>
                            <Input
                                v-model="form.number_of_days"
                                type="number"
                                required
                            />
                            <p
                                v-if="errors_from_backend.number_of_days"
                                class="mt-1 text-sm text-red-500"
                            >
                                {{ errors_from_backend.number_of_days }}
                            </p>
                        </div>

                        <div class="mt-4 max-w-46">
                            <Button
                                type="button"
                                variant="outline"
                                class="flex items-center gap-2 bg-gradient-to-r from-[#349083] to-[#e3ea4e] text-white"
                                @click="generate"
                            >
                                Generate
                            </Button>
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
                                        {{
                                            props.employee_shift.shift
                                                .shift_name
                                        }}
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
                                            <tr
                                                v-for="sched in props
                                                    .employee_shift.shift
                                                    .shift_schedules"
                                                :key="sched.day_of_week"
                                                class="border-t border-gray-200"
                                            >
                                                <!-- Day -->
                                                <td class="px-2 py-1">
                                                    {{
                                                        dayNumberToName(
                                                            sched.day_of_week,
                                                        )
                                                    }}
                                                </td>

                                                <!-- AM Time In -->
                                                <td class="px-2 py-1">
                                                    <span
                                                        v-if="sched.is_rest_day"
                                                        class="text-gray-400"
                                                        >—</span
                                                    >
                                                    <span v-else>
                                                        {{
                                                            sched.required_am_time_in
                                                                ? formatTo12Hour(
                                                                      sched.required_am_time_in,
                                                                  )
                                                                : '—'
                                                        }}
                                                    </span>
                                                </td>

                                                <!-- AM Time Out -->
                                                <td class="px-2 py-1">
                                                    <span
                                                        v-if="sched.is_rest_day"
                                                        class="text-gray-400"
                                                        >—</span
                                                    >
                                                    <span v-else>
                                                        {{
                                                            sched.required_am_time_out
                                                                ? formatTo12Hour(
                                                                      sched.required_am_time_out,
                                                                  )
                                                                : '—'
                                                        }}
                                                    </span>
                                                </td>

                                                <!-- PM Time In -->
                                                <td class="px-2 py-1">
                                                    <span
                                                        v-if="sched.is_rest_day"
                                                        class="text-gray-400"
                                                        >—</span
                                                    >
                                                    <span v-else>
                                                        {{
                                                            sched.required_pm_time_in
                                                                ? formatTo12Hour(
                                                                      sched.required_pm_time_in,
                                                                  )
                                                                : '—'
                                                        }}
                                                    </span>
                                                </td>

                                                <!-- PM Time Out -->
                                                <td class="px-2 py-1">
                                                    <span
                                                        v-if="sched.is_rest_day"
                                                        class="text-gray-400"
                                                        >—</span
                                                    >
                                                    <span v-else>
                                                        {{
                                                            sched.required_pm_time_out
                                                                ? formatTo12Hour(
                                                                      sched.required_pm_time_out,
                                                                  )
                                                                : '—'
                                                        }}
                                                    </span>
                                                </td>
                                            </tr>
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
                        @click="save_attendance"
                    >
                        Save Attendance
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
                        <BaseTable
                            :columns="[
                                { key: 'date', label: 'Date' },
                                { key: 'day_of_week', label: 'Day' },
                                { key: 'time_in_am', label: 'AM Time In' },
                                { key: 'time_out_am', label: 'AM Time Out' },
                                { key: 'time_in_pm', label: 'PM Time In' },
                                { key: 'time_out_pm', label: 'PM Time Out' },
                            ]"
                            :rows="attendance_data"
                        >
                            <!-- AM Time In-->
                            <template #cell-time_in_am="{ row }">
                                <!-- If restday-->
                                <template v-if="(row as any).is_rest_day">
                                </template>

                                <template
                                    v-else-if="
                                        (row as any).type_of_leave !== null
                                    "
                                >
                                </template>

                                <template
                                    v-else-if="
                                        (row as any).required_am_time_in ===
                                        null
                                    "
                                >
                                </template>

                                <template
                                    v-else-if="disable_time_in(row as any)"
                                >
                                    <Input
                                        type="time"
                                        class="cursor-not-allowed rounded border bg-gray-300 p-1"
                                        disabled
                                    />
                                </template>

                                <template v-else>
                                    <Input
                                        type="time"
                                        class="rounded border p-1"
                                        v-model="(row as any).am_time_in"
                                    >
                                    </Input>
                                </template>
                            </template>

                            <!-- AM Time Out -->
                            <template #cell-time_out_am="{ row }">
                                <template v-if="(row as any).is_rest_day">
                                    <div class="py-1">
                                        <span
                                            class="block w-full text-right font-semibold text-green-400"
                                        >
                                            Rest Day
                                        </span>
                                    </div>
                                </template>

                                <template
                                    v-else-if="
                                        (row as any).type_of_leave !== null
                                    "
                                >
                                    <div class="py-1">
                                        <span
                                            class="block w-full text-right font-semibold text-green-400"
                                        >
                                            {{ (row as any).type_of_leave }}
                                        </span>
                                    </div>
                                </template>

                                <template
                                    v-else-if="
                                        (row as any).required_am_time_out ===
                                        null
                                    "
                                >
                                </template>

                                <template
                                    v-else-if="disable_time_out(row as any)"
                                >
                                    <Input
                                        type="time"
                                        class="cursor-not-allowed rounded border bg-gray-300 p-1"
                                        disabled
                                        v-bind:model-value="
                                            previous_time_log?.am_time_out || ''
                                        "
                                    />
                                </template>

                                <template v-else>
                                    <Input
                                        type="time"
                                        class="rounded border p-1"
                                        v-model="(row as any).am_time_out"
                                    >
                                    </Input>
                                </template>
                            </template>

                            <!-- PM Time In-->
                            <template #cell-time_in_pm="{ row }">
                                <template v-if="(row as any).is_rest_day">
                                </template>

                                <template
                                    v-else-if="
                                        (row as any).type_of_leave !== null
                                    "
                                >
                                </template>

                                <template
                                    v-else-if="
                                        (row as any).required_pm_time_in ===
                                        null
                                    "
                                >
                                </template>

                                <template
                                    v-else-if="disable_time_in(row as any)"
                                >
                                    <Input
                                        type="time"
                                        class="cursor-not-allowed rounded border bg-gray-300 p-1"
                                        disabled
                                    />
                                </template>

                                <template v-else>
                                    <Input
                                        type="time"
                                        class="rounded border p-1"
                                        v-model="(row as any).pm_time_in"
                                    >
                                    </Input>
                                </template>
                            </template>

                            <!-- PM Time Out-->
                            <template #cell-time_out_pm="{ row }">
                                <template v-if="(row as any).is_rest_day">
                                </template>

                                <template
                                    v-else-if="
                                        (row as any).type_of_leave !== null
                                    "
                                >
                                </template>

                                <template
                                    v-else-if="
                                        (row as any).required_pm_time_out ===
                                        null
                                    "
                                >
                                </template>

                                <template
                                    v-else-if="disable_time_out(row as any)"
                                >
                                    <Input
                                        type="time"
                                        class="cursor-not-allowed rounded border bg-gray-300 p-1"
                                        disabled
                                        v-bind:model-value="
                                            previous_time_log?.pm_time_out || ''
                                        "
                                    />
                                </template>

                                <template v-else>
                                    <Input
                                        type="time"
                                        class="rounded border p-1"
                                        v-model="(row as any).pm_time_out"
                                    >
                                    </Input>
                                </template>
                            </template>

                            <template #empty>
                                <div class="text-gray-500">
                                    <strong>No dates yet.</strong><br />
                                    Select date & number of days
                                </div>
                            </template>
                        </BaseTable>
                    </div>
                </TabsContent>
            </Tabs>
        </div>
    </AppLayout>
</template>
