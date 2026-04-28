<script setup>
import {
    Pagination,
    PaginationContent,
    PaginationEllipsis,
    PaginationItem,
    PaginationNext,
    PaginationPrevious,
} from '@/components/ui/pagination';

const props = defineProps({
    page: Number,
    perPage: Number,
    total: Number,
    prevUrl: String,
    nextUrl: String,
    pageParam: { type: String, required: true },
});

const emit = defineEmits(['navigate']);
</script>

<template>
    <div class="mt-6 flex justify-center">
        <Pagination
            v-slot="{ page }"
            :items-per-page="perPage"
            :total="total"
            :default-page="page"
        >
            <PaginationContent v-slot="{ items }">
                <!-- Previous -->
                <PaginationPrevious
                    :disabled="!prevUrl"
                    @click="emit('navigate', prevUrl)"
                />

                <!-- Page Numbers -->
                <template v-for="item in items" :key="item.value">
                    <PaginationItem
                        v-if="item.type === 'page'"
                        :value="item.value"
                        :is-active="item.value === page"
                        @click="emit('navigate', `?${pageParam}=${item.value}`)"
                    >
                        {{ item.value }}
                    </PaginationItem>
                </template>

                <PaginationEllipsis />

                <!-- Next -->
                <PaginationNext
                    :disabled="!nextUrl"
                    @click="emit('navigate', nextUrl)"
                />
            </PaginationContent>
        </Pagination>
    </div>
</template>
