<script setup lang="ts">
import { computed } from "vue";
import { Badge } from "@/components/ui/badge";
import { TableCell, TableRow } from "@/components/ui/table";
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from "@/components/ui/tooltip";
import DotDropDownMenuActions from "@/components/DotDropDownMenuActions.vue";

// Define Props
const props = defineProps<{
    employee: any; // Ideally use the Employee interface
}>();

// Define Emits
const emit = defineEmits(["view", "archive"]);

/**
 * Utility to format strings to Title Case
 */
const toTitle = (str: string | null | undefined): string => {
    if (!str) return "";
    return str
        .toLowerCase()
        .replace(/(^\w|\s\w)/g, (m: string) => m.toUpperCase());
};

/**
 * Computed Full Name logic
 */
const fullName = computed(() => {
    const first = toTitle(props.employee.first_name);
    const middle = props.employee.middle_name ? ` ${toTitle(props.employee.middle_name)} ` : " ";
    const last = toTitle(props.employee.last_name);
    return `${first}${middle}${last}`;
});
</script>

<template>
    <TableRow>
        <TableCell class="font-medium whitespace-nowrap">
            {{ employee.employee_id }}
        </TableCell>

        <TableCell class="flex items-center gap-3 whitespace-nowrap">
            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary/10 text-xs font-medium text-primary">
                {{ (employee.first_name[0] || "") + (employee.last_name[0] || "") }}
            </div>
            <div class="flex flex-col">
                <div class="font-medium text-gray-900">{{ fullName }}</div>
                <div class="text-xs font-medium text-gray-500">{{ employee.email }}</div>
            </div>
        </TableCell>

        <TableCell class="whitespace-nowrap">
            <Badge v-if="!employee.positions?.length" variant="default">N/A</Badge>
            <template v-else>
                <Badge variant="secondary">
                    {{ toTitle(employee.positions[0].name) }}
                </Badge>
                
                <TooltipProvider v-if="employee.positions.length > 1">
                    <Tooltip>
                        <TooltipTrigger as-child>
                            <Badge class="ml-1 cursor-pointer bg-zinc-400 text-white">
                                +{{ employee.positions.length - 1 }}
                            </Badge>
                        </TooltipTrigger>
                        <TooltipContent side="top" align="start">
                            <div class="max-w-[220px] text-sm">
                                {{ employee.positions.slice(1).map((p: any) => p.name).join(", ") }}
                            </div>
                        </TooltipContent>
                    </Tooltip>
                </TooltipProvider>
            </template>
        </TableCell>

        <TableCell class="whitespace-nowrap">
            <Badge v-if="!employee.positions?.length" variant="default">N/A</Badge>
            <template v-else>
                <Badge variant="secondary">
                    {{ toTitle(employee.positions[0].unit.name) }}
                </Badge>

                <TooltipProvider v-if="employee.positions.length > 1">
                    <Tooltip>
                        <TooltipTrigger as-child>
                            <Badge class="ml-1 cursor-pointer bg-zinc-400 text-white">
                                +{{ employee.positions.length - 1 }}
                            </Badge>
                        </TooltipTrigger>
                        <TooltipContent side="top" align="start">
                            <div class="max-w-[260px] space-y-1 text-sm">
                                <div v-for="pos in employee.positions" :key="pos.uuid" class="flex justify-between gap-2">
                                    <span class="font-medium">{{ pos.name }}</span>
                                    <span class="text-muted-foreground italic">{{ pos.unit.name }}</span>
                                </div>
                            </div>
                        </TooltipContent>
                    </Tooltip>
                </TooltipProvider>
            </template>
        </TableCell>

        <TableCell class="whitespace-nowrap">
            <Badge variant="secondary">{{ employee.shift_name }}</Badge>
        </TableCell>

        <TableCell class="whitespace-nowrap">
            <Badge :variant="employee.status" class="flex items-center gap-2">
                {{ toTitle(employee.status) }}
            </Badge>
        </TableCell>

        <TableCell>
            <DotDropDownMenuActions
                :item="employee"
                :showView="true"
                :showArchive="true"
                @view="emit('view', employee.raw)"
                @archive="emit('archive', employee.uuid)"
            />
        </TableCell>
    </TableRow>
</template>