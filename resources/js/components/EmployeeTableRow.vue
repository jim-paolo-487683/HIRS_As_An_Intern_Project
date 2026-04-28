<script setup lang="ts">
import DotDropDownMenuActions from '@/components/DotDropDownMenuActions.vue';
import { Badge } from '@/components/ui/badge';
import { TableCell, TableRow } from '@/components/ui/table';
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from '@/components/ui/tooltip';

interface Asset {
    uuid: string;
    name: string;
    unit: {
        name: string;
    };
}

interface AssetAssignment {
    uuid: string;
    asset: Asset;
}

interface Employee {
    uuid: string;
    employee_id: string;
    first_name: string;
    middle_name?: string;
    last_name: string;
    email: string;
    status: string;
    asset_assignments: AssetAssignment[];
}

interface Props {
    employee: Employee;
}

const props = defineProps<Props>();

const emit = defineEmits<{
    view: [employee: Employee];
}>();

const getFullName = (employee: Employee) => {
    return [employee.first_name, employee.middle_name, employee.last_name]
        .filter(Boolean)
        .join(' ');
};

const getStatusVariant = (status: string) => {
    const variants: Record<string, string> = {
        active: 'active',
        on_leave: 'on_leave',
        awol: 'awol',
        suspended: 'suspended',
        resigned: 'resigned',
        terminated: 'terminated',
    };
    return variants[status] || 'default';
};

const formatStatus = (status: string) => {
    return status.charAt(0).toUpperCase() + status.slice(1).replace('_', ' ');
};
</script>

<template>
    <TableRow>
        <!-- Employee ID -->
        <TableCell class="whitespace-nowrap font-medium">
            {{ employee.employee_id }}
        </TableCell>

        <!-- Name -->
        <TableCell class="whitespace-nowrap">
            {{ getFullName(employee) }}
        </TableCell>

        <!-- Assigned Assets -->
        <TableCell class="text-center">
            <TooltipProvider v-if="employee.asset_assignments?.length">
                <Tooltip>
                    <TooltipTrigger as-child>
                        <Badge variant="outline" class="cursor-pointer">
                            {{ employee.asset_assignments.length }}
                            {{ employee.asset_assignments.length === 1 ? 'asset' : 'assets' }}
                        </Badge>
                    </TooltipTrigger>
                    <TooltipContent>
                        <div class="max-w-[260px] space-y-1 text-sm">
                            <div
                                v-for="assignment in employee.asset_assignments"
                                :key="assignment.uuid"
                                class="flex justify-between gap-2"
                            >
                                <span class="font-medium">
                                    {{ assignment.asset.name }}
                                </span>
                                <span class="italic text-muted-foreground">
                                    {{ assignment.asset.unit.name }}
                                </span>
                            </div>
                        </div>
                    </TooltipContent>
                </Tooltip>
            </TooltipProvider>
            <span v-else class="text-muted-foreground text-sm">No assets</span>
        </TableCell>

        <!-- Units -->
        <TableCell class="whitespace-nowrap">
            <div v-if="employee.asset_assignments?.length" class="space-y-1">
                <div
                    v-for="(assignment, index) in employee.asset_assignments.slice(0, 2)"
                    :key="assignment.uuid"
                    class="text-sm text-muted-foreground"
                >
                    {{ assignment.asset.unit.name }}
                </div>
                <div
                    v-if="employee.asset_assignments.length > 2"
                    class="text-xs text-muted-foreground"
                >
                    +{{ employee.asset_assignments.length - 2 }} more
                </div>
            </div>
            <span v-else class="text-sm text-muted-foreground">-</span>
        </TableCell>

        <!-- Status -->
        <TableCell class="whitespace-nowrap">
            <Badge :variant="getStatusVariant(employee.status)">
                {{ formatStatus(employee.status) }}
            </Badge>
        </TableCell>

        <!-- Actions -->
        <TableCell>
            <DotDropDownMenuActions
                :item="employee"
                :showView="true"
                @view="emit('view', employee)"
            />
        </TableCell>
    </TableRow>
</template>