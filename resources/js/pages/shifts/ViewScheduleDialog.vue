<script setup lang="ts">
import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { Badge } from '@/components/ui/badge';
import { type Shift } from '@/types';
import { computed } from 'vue';

// Props
const props = defineProps<{
    open: boolean;
    shift?: Shift | null;
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
}>();

const localOpen = computed({
    get: () => props.open,
    set: (value: boolean) => emit('update:open', value),
});

const dayNames = [
    'Sunday',
    'Monday',
    'Tuesday',
    'Wednesday',
    'Thursday',
    'Friday',
    'Saturday',
];

const schedulesByDay = computed(() => {
    if (!props.shift?.shift_schedules) return [];
    return props.shift.shift_schedules.sort(
        (a, b) => a.day_of_week - b.day_of_week,
    );
});

const closeDialog = () => {
    emit('update:open', false);
};
</script>

<template>
    <Dialog v-model:open="localOpen">
        <DialogContent
            class="max-h-[90vh] w-[1400px] max-w-full overflow-y-auto rounded-lg p-6"
        >
            <DialogHeader>
                <DialogTitle>
                    View Schedules - {{ props.shift?.shift_name || 'Shift' }}
                </DialogTitle>
            </DialogHeader>

            <Table class="mt-4 w-full table-auto whitespace-nowrap">
                <TableHeader>
                    <TableRow>
                        <TableHead>Day</TableHead>
                        <TableHead>AM In</TableHead>
                        <TableHead>AM Out</TableHead>
                        <TableHead>PM In</TableHead>
                        <TableHead>PM Out</TableHead>
                        <TableHead>Break</TableHead>
                        <TableHead>Grace</TableHead>
                        <TableHead>Hours</TableHead>
                        <TableHead>Flags</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow
                        v-for="schedule in schedulesByDay"
                        :key="schedule.uuid"
                        :class="schedule.is_rest_day ? 'bg-muted/50' : ''"
                    >
                        <TableCell>{{ dayNames[schedule.day_of_week] }}</TableCell>
                        <TableCell>{{ schedule.required_am_time_in || '-' }}</TableCell>
                        <TableCell>{{ schedule.required_am_time_out || '-' }}</TableCell>
                        <TableCell>{{ schedule.required_pm_time_in || '-' }}</TableCell>
                        <TableCell>{{ schedule.required_pm_time_out || '-' }}</TableCell>
                        <TableCell class="text-center">{{ schedule.break_minutes ?? 0 }}</TableCell>
                        <TableCell class="text-center">{{ schedule.grace_period_minutes ?? 0 }}</TableCell>
                        <TableCell class="text-center">{{ schedule.required_hours_per_day ?? 0 }}</TableCell>
                        <TableCell>
                            <div class="flex flex-wrap gap-1">
                                <Badge v-if="schedule.is_rest_day" variant="secondary" class="text-xs">
                                    Rest Day
                                </Badge>
                                <Badge v-else-if="schedule.is_flexi" variant="outline" class="text-xs">
                                    Flexi
                                </Badge>
                                <Badge v-else variant="default" class="text-xs">
                                    Active
                                </Badge>
                                <Badge v-if="schedule.cross_midnight" variant="destructive" class="text-xs">
                                    Cross Midnight
                                </Badge>
                            </div>
                        </TableCell>
                    </TableRow>

                    <TableRow v-if="schedulesByDay.length === 0">
                        <TableCell colspan="9" class="text-center py-8 text-muted-foreground">
                            No schedules available
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>

            <div class="mt-4 flex justify-end">
                <Button variant="outline" @click="closeDialog">
                    Close
                </Button>
            </div>
        </DialogContent>
    </Dialog>
</template>
