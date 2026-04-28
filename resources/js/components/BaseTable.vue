<script setup>
import {
    Table,
    TableBody,
    TableCaption,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';

const props = defineProps({
    caption: String,
    columns: Array, // [{ key:'id', label:'ID' }]
    rows: Array, // actual row data
});
</script>
<template>
    <div>
        <Table>
            <TableCaption v-if="caption">
                {{ caption }}
            </TableCaption>

            <TableHeader>
                <TableRow>
                    <TableHead v-for="col in columns" :key="col.key">
                        {{ col.label }}
                    </TableHead>

                    <!-- Column for actions (optional) -->
                    <TableHead v-if="$slots.actionsHeader">
                        <slot name="actionsHeader"></slot>
                    </TableHead>
                </TableRow>
            </TableHeader>

            <TableBody>
                <TableRow 
                    v-for="row in rows" 
                    :key="row.id"
                    class="cursor-pointer hover:bg-gray-100 transition"
                    @click="$emit('row-click', row)">
                    <!-- Dynamic cells -->
                    <TableCell v-for="col in columns" :key="col.key">
                        <slot
                            :name="`cell-${col.key}`"
                            :row="row"
                            :value="row[col.key]"
                        >
                            {{ row[col.key] }}
                        </slot>
                    </TableCell>

                    <!-- Reusable actions via slots -->
                    <TableCell v-if="$slots.actions">
                        <slot name="actions" :row="row"></slot>
                    </TableCell>
                </TableRow>

                <!-- Empty state -->
                <TableRow v-if="rows.length === 0">
                    <TableCell
                        :colspan="columns.length + ($slots.actions ? 1 : 0)"
                    >
                        <slot name="empty">
                            No records found.
                        </slot>
                    </TableCell>
                </TableRow>
            </TableBody>
        </Table>
    </div>
</template>
