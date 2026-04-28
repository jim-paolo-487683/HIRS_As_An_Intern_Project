<script setup lang="ts">
import { Badge } from "@/components/ui/badge";
import { TableCell, TableRow } from "@/components/ui/table";
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from "@/components/ui/tooltip";
import DotDropDownMenuActions from "@/components/DotDropDownMenuActions.vue";
import { computed } from "vue";

// Replace 'any' with your actual Employee interface if available
const props = defineProps<{
    employee: any;
}>();

const emit = defineEmits(["view"]);

/**
 * Formats a string to Title Case (e.g., "JOHN DOE" -> "John Doe")
 * Explicitly typing (m: string) fixes your error.
 */
const toTitle = (str: string | null | undefined): string => {
    if (!str) return "";
    return str
        .toLowerCase()
        .replace(/(^\w|\s\w)/g, (m: string) => m.toUpperCase());
};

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

        <TableCell>
            <Badge v-if="!employee.asset_assignments?.length" variant="default">N/A</Badge>
            <template v-else>
                <Badge variant="secondary">
                    {{ toTitle(employee.asset_assignments[0].asset.name) }}
                </Badge>
                
                <TooltipProvider v-if="employee.asset_assignments.length > 1">
                    <Tooltip>
                        <TooltipTrigger as-child>
                            <Badge class="ml-1 cursor-pointer bg-zinc-400 text-white">
                                +{{ employee.asset_assignments.length - 1 }}
                            </Badge>
                        </TooltipTrigger>
                        <TooltipContent side="top" align="start">
                            <div class="max-w-[220px] text-sm">
                                {{ employee.asset_assignments.slice(1).map((a: any) => a.asset.name).join(", ") }}
                            </div>
                        </TooltipContent>
                    </Tooltip>
                </TooltipProvider>
            </template>
        </TableCell>

        <TableCell>
             <Badge v-if="!employee.asset_assignments?.length" variant="default">N/A</Badge>
             <Badge v-else variant="secondary">
                {{ toTitle(employee.asset_assignments[0].asset.unit.name) }}
             </Badge>
        </TableCell>

        <TableCell>
            <Badge :variant="employee.status">
                {{ toTitle(employee.status) }}
            </Badge>
        </TableCell>

        <TableCell>
            <DotDropDownMenuActions
                :item="employee"
                :showView="true"
                @view="emit('view', employee.raw)"
            />
        </TableCell>
    </TableRow>
</template>