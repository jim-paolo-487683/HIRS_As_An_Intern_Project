<script setup lang="ts">
import {
    Accordion,
    AccordionContent,
    AccordionItem,
    AccordionTrigger,
} from '@/components/ui/accordion';
import Button from '@/components/ui/button/Button.vue';
import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import {
    FormControl,
    FormField,
    FormItem,
    FormLabel,
    FormMessage,
} from '@/components/ui/form';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { Switch } from '@/components/ui/switch';
import { useForm } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import { toast } from 'vue-sonner';

const props = defineProps<{
    open: boolean;
    shiftUUID: string;
    existingSchedules?: Array<any>; // optional schedules for editing
    isthere_sched: boolean;
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'submitted'): void;
}>();

const days = [
    'sunday',
    'monday',
    'tuesday',
    'wednesday',
    'thursday',
    'friday',
    'saturday',
];


const dayMap: Record<string, number> = {
    sunday: 0,
    monday: 1,
    tuesday: 2,
    wednesday: 3,
    thursday: 4,
    friday: 5,
    saturday: 6,
};

// initialize reactive form values
const formValues = ref<Record<string, any>>(
    Object.fromEntries(
        days.map((day) => [
            day,
            {
                is_rest_day: false,
                is_flexi: false,
                required_am_time_in: '',
                required_am_time_out: '',
                required_pm_time_in: '',
                required_pm_time_out: '',
                break_minutes: '',
                grace_period_minutes: '',
                required_hours_per_day: '',
                flexi_time_from: '',
                flexi_time_to: '',
                cross_midnight: false,
            },
        ]),
    ),
);

// Watch for existingSchedules to prefill form
watch(
    () => props.existingSchedules,
    (schedules) => {
        if (schedules && schedules.length) {
            schedules.forEach((schedule) => {
                if (formValues.value[schedule.day_of_week]) {
                    formValues.value[schedule.day_of_week] = {
                        ...formValues.value[schedule.day_of_week],
                        ...schedule,
                    };
                }
            });
        }
    },
    { immediate: true },
);

// Inertia form
const form = useForm({
    shift_uuid: null as string | null,
    schedules: [] as any[],
});

// reset dependent fields if rest day is checked
const handleRestDay = (day: string) => {
    if (formValues.value[day].is_rest_day) {
        Object.assign(formValues.value[day], {
            is_flexi: false,
            required_am_time_in: '',
            required_am_time_out: '',
            required_pm_time_in: '',
            required_pm_time_out: '',
            break_minutes: '',
            grace_period_minutes: '',
            required_hours_per_day: '',
            flexi_time_from: '',
            flexi_time_to: '',
            cross_midnight: false,
        });
    }
};

// reset flexi dependent fields if toggled off
const handleFlexiChange = (day: string) => {
    if (!formValues.value[day].is_flexi) {
        formValues.value[day].flexi_time_from = '';
        formValues.value[day].flexi_time_to = '';
    }
};

// computed: count of active schedules
const scheduledDaysCount = computed(
    () => days.filter((day) => !formValues.value[day].is_rest_day).length,
);
const showspinner = ref(false);
// submit form
const onSubmitForm = () => {
    if (!props.shiftUUID) {
        toast.error('Please select a shift first.');
        return;
    }
    showspinner.value = true;
    form.shift_uuid = props.shiftUUID;

      form.schedules = days.map((day) => ({
        day_of_week: dayMap[day],
        ...formValues.value[day],
    }));

    console.log('FORM DATA SENT TO BACKEND:', form.data());

    form.post('/shift-schedules', {
        preserveScroll: true,
        onSuccess: () => {
            toast.success('Schedules saved successfully!');
            closeDialog();
            emit('submitted');
            showspinner.value = false;
        },
        onError: (errors) => {
            console.error(errors);
            toast.error('Failed to save schedules');
        },
    });
};

const dialogTitle = computed(() => {
    if (!props.shiftUUID) return 'Add Schedule';
    const hasSchedules =
        props.existingSchedules && props.existingSchedules.length > 0;
    return hasSchedules ? 'Edit Schedule' : 'Add Schedule';
});

// reset form values
const resetForm = () => {
    days.forEach((day) => {
        formValues.value[day] = {
            is_rest_day: false,
            is_flexi: false,
            required_am_time_in: '',
            required_am_time_out: '',
            required_pm_time_in: '',
            required_pm_time_out: '',
            break_minutes: 0,
            grace_period_minutes: 0,
            required_hours_per_day: 8,
            flexi_time_from: '',
            flexi_time_to: '',
            cross_midnight: false,
        };
    });
    form.reset();
};

// close dialog
const closeDialog = () => {
    resetForm();
    emit('update:open', false);
};
</script>
<template>
    <Dialog v-model:open="props.open">
        <DialogContent
            class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-lg p-6"
        >
            <DialogHeader>
                <DialogTitle>{{
                    isthere_sched === true ? 'EDIT' : 'ADD'
                }}</DialogTitle>
            </DialogHeader>

            <Accordion type="single" collapsible class="w-full">
                <AccordionItem v-for="day in days" :key="day" :value="day">
                    <AccordionTrigger>
                        {{ day.charAt(0).toUpperCase() + day.slice(1) }}
                        <span class="ml-2 text-sm text-muted-foreground">
                            -
                            {{
                                formValues[day].is_rest_day
                                    ? 'Rest Day'
                                    : formValues[day].is_flexi
                                      ? 'Flexi'
                                      : 'Active'
                            }}
                        </span>
                    </AccordionTrigger>
                    <AccordionContent>
                        <div class="mt-3 grid grid-cols-1 gap-4 md:grid-cols-2">
                            <!-- Rest Day -->
                            <FormField
                                v-slot="{ componentField }"
                                :name="`${day}.is_rest_day`"
                            >
                                <FormItem
                                    class="col-span-1 flex items-center justify-between md:col-span-2"
                                >
                                    <FormLabel class="mr-2">Rest Day</FormLabel>
                                    <FormControl>
                                        <Switch
                                            v-model="
                                                formValues[day].is_rest_day
                                            "
                                            @change="handleRestDay(day)"
                                        />
                                    </FormControl>
                                    <FormMessage />
                                </FormItem>
                            </FormField>

                            <!-- Flexi -->
                            <FormField
                                v-slot="{ componentField }"
                                :name="`${day}.is_flexi`"
                            >
                                <FormItem
                                    class="col-span-1 flex items-center justify-between md:col-span-2"
                                >
                                    <FormLabel class="mr-2"
                                        >Flexi Schedule</FormLabel
                                    >
                                    <FormControl>
                                        <Switch
                                            v-model="formValues[day].is_flexi"
                                            :disabled="
                                                formValues[day].is_rest_day
                                            "
                                            @change="handleFlexiChange(day)"
                                        />
                                    </FormControl>
                                    <FormMessage />
                                </FormItem>
                            </FormField>

                            <!-- Cross Midnight -->
                            <FormField
                                v-slot="{ componentField }"
                                :name="`${day}.cross_midnight`"
                            >
                                <FormItem
                                    class="col-span-1 flex items-center justify-between md:col-span-2"
                                >
                                    <FormLabel class="mr-2"
                                        >Cross Midnight</FormLabel
                                    >
                                    <FormControl>
                                        <Switch
                                            v-model="
                                                formValues[day].cross_midnight
                                            "
                                            :disabled="
                                                formValues[day].is_rest_day ||
                                                formValues[day].is_flexi
                                            "
                                        />
                                    </FormControl>
                                    <FormMessage />
                                </FormItem>
                            </FormField>

                            <!-- AM/PM Times -->
                            <FormField
                                v-slot="{ componentField }"
                                :name="`${day}.required_am_time_in`"
                            >
                                <FormItem>
                                    <FormLabel>AM Time In</FormLabel>
                                    <FormControl>
                                        <Input
                                            type="time"
                                            v-model="formValues[day].required_am_time_in"
                                            :disabled="
                                                formValues[day].is_rest_day ||
                                                formValues[day].is_flexi
                                            "
                                            class="w-full"
                                        />
                                    </FormControl>
                                    <FormMessage />
                                </FormItem>
                            </FormField>

                            <FormField
                                v-slot="{ componentField }"
                                :name="`${day}.required_am_time_out`"
                            >
                                <FormItem>
                                    <FormLabel>AM Time Out</FormLabel>
                                    <FormControl>
                                        <Input
                                            type="time"
                                            v-model="
                                                formValues[day].required_am_time_out
                                            "
                                            :disabled="
                                                formValues[day].is_rest_day ||
                                                formValues[day].is_flexi
                                            "
                                            class="w-full"
                                        />
                                    </FormControl>
                                    <FormMessage />
                                </FormItem>
                            </FormField>

                            <FormField
                                v-slot="{ componentField }"
                                :name="`${day}.required_pm_time_in`"
                            >
                                <FormItem>
                                    <FormLabel>PM Time In</FormLabel>
                                    <FormControl>
                                        <Input
                                            type="time"
                                            v-model="formValues[day].required_pm_time_in"
                                            :disabled="
                                                formValues[day].is_rest_day ||
                                                formValues[day].is_flexi
                                            "
                                            class="w-full"
                                        />
                                    </FormControl>
                                    <FormMessage />
                                </FormItem>
                            </FormField>

                            <FormField
                                v-slot="{ componentField }"
                                :name="`${day}.required_pm_time_out`"
                            >
                                <FormItem>
                                    <FormLabel>PM Time Out</FormLabel>
                                    <FormControl>
                                        <Input
                                            type="time"
                                            v-model="
                                                formValues[day].required_pm_time_out
                                            "
                                            :disabled="
                                                formValues[day].is_rest_day ||
                                                formValues[day].is_flexi
                                            "
                                            class="w-full"
                                        />
                                    </FormControl>
                                    <FormMessage />
                                </FormItem>
                            </FormField>

                            <!-- Flexi Times -->
                            <FormField
                                v-slot="{ componentField }"
                                :name="`${day}.flexi_time_from`"
                            >
                                <FormItem>
                                    <FormLabel>Flexi Time From</FormLabel>
                                    <FormControl>
                                        <Input
                                            type="time"
                                            v-model="
                                                formValues[day].flexi_time_from
                                            "
                                            :disabled="
                                                !formValues[day].is_flexi ||
                                                formValues[day].is_rest_day
                                            "
                                            class="w-full"
                                        />
                                    </FormControl>
                                    <FormMessage />
                                </FormItem>
                            </FormField>

                            <FormField
                                v-slot="{ componentField }"
                                :name="`${day}.flexi_time_to`"
                            >
                                <FormItem>
                                    <FormLabel>Flexi Time To</FormLabel>
                                    <FormControl>
                                        <Input
                                            type="time"
                                            v-model="
                                                formValues[day].flexi_time_to
                                            "
                                            :disabled="
                                                !formValues[day].is_flexi ||
                                                formValues[day].is_rest_day
                                            "
                                            class="w-full"
                                        />
                                    </FormControl>
                                    <FormMessage />
                                </FormItem>
                            </FormField>

                            <!-- Break -->
                            <FormField
                                v-slot="{ componentField }"
                                :name="`${day}.break_minutes`"
                            >
                                <FormItem>
                                    <FormLabel>Break Minutes</FormLabel>
                                    <FormControl>
                                        <Input
                                            type="number"
                                            v-model="
                                                formValues[day].break_minutes
                                            "
                                            :disabled="
                                                formValues[day].is_rest_day
                                            "
                                            placeholder="60"
                                            class="w-full"
                                        />
                                    </FormControl>
                                    <FormMessage />
                                </FormItem>
                            </FormField>

                            <!-- Grace Period -->
                            <FormField
                                v-slot="{ componentField }"
                                :name="`${day}.grace_period_minutes`"
                            >
                                <FormItem>
                                    <FormLabel
                                        >Grace Period (Minutes)</FormLabel
                                    >
                                    <FormControl>
                                        <Input
                                            type="number"
                                            v-model="
                                                formValues[day]
                                                    .grace_period_minutes
                                            "
                                            :disabled="
                                                formValues[day].is_rest_day
                                            "
                                            placeholder="5"
                                            class="w-full"
                                        />
                                    </FormControl>
                                    <FormMessage />
                                </FormItem>
                            </FormField>

                            <!-- Required Hours -->
                            <FormField
                                v-slot="{ componentField }"
                                :name="`${day}.required_hours_per_day`"
                            >
                                <FormItem>
                                    <FormLabel>Required Hours</FormLabel>
                                    <FormControl>
                                        <Input
                                            type="number"
                                            v-model="
                                                formValues[day]
                                                    .required_hours_per_day
                                            "
                                            :disabled="
                                                formValues[day].is_rest_day
                                            "
                                            placeholder="8"
                                            class="w-full"
                                        />
                                    </FormControl>
                                    <FormMessage />
                                </FormItem>
                            </FormField>
                        </div>
                    </AccordionContent>
                </AccordionItem>
            </Accordion>

            <div class="mt-4 flex justify-end gap-2">
                <Button variant="secondary" @click="closeDialog">Cancel</Button>
                <Button variant="bridge_digital" @click="onSubmitForm">
                    <Spinner v-if="showspinner" />

                    Save Schedule</Button
                >
            </div>
        </DialogContent>
    </Dialog>
</template>
