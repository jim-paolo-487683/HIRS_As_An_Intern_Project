<script setup lang="ts">
import { Skeleton } from '@/components/ui/skeleton';
import { TableCell, TableRow } from '@/components/ui/table';

interface Props {
    rows?: number;
}

withDefaults(defineProps<Props>(), {
    rows: 5,
});
</script>

<template>
    <TableRow v-for="i in rows" :key="`skeleton-${i}`">
        <!-- Employee ID -->
        <TableCell>
            <Skeleton class="h-4 w-20" />
        </TableCell>

        <!-- Name -->
        <TableCell>
            <div class="flex items-center gap-3">
                <Skeleton class="h-8 w-8 rounded-full" />
                <div class="space-y-2">
                    <Skeleton class="h-4 w-32" />
                    <Skeleton class="h-3 w-40" />
                </div>
            </div>
        </TableCell>

        <!-- Assigned Assets -->
        <TableCell>
            <Skeleton class="h-5 w-24" />
        </TableCell>

        <!-- Units -->
        <TableCell>
            <Skeleton class="h-5 w-28" />
        </TableCell>

        <!-- Status -->
        <TableCell>
            <Skeleton class="h-5 w-20" />
        </TableCell>

        <!-- Actions -->
        <TableCell>
            <Skeleton class="h-8 w-8 rounded" />
        </TableCell>
    </TableRow>
</template>