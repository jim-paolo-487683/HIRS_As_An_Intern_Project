<script setup lang="ts">
import {
    Pagination,
    PaginationContent,
    PaginationEllipsis,
    PaginationItem,
    PaginationNext,
    PaginationPrevious,
} from '@/components/ui/pagination';

// Strict interface matching your Laravel Controller output
export interface LaravelPagination {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

const props = defineProps<{
    data: LaravelPagination;
    isLoading?: boolean;
    searchQuery?: string;
}>();

const emit = defineEmits(['paginate']);

/**
 * Handles clicks on specific page numbers.
 * Manually builds the query string to include the search term.
 */
const handlePageClick = (page: number) => {
    if (props.isLoading) return;
    // Replicates logic from Employee.vue
    const url = `?page=${page}${props.searchQuery ? `&search=${props.searchQuery}` : ''}`;
    emit('paginate', url);
};

/**
 * Handles Prev/Next buttons using the full URLs provided by Laravel.
 */
const handleUrlClick = (url: string | null) => {
    if (!url || props.isLoading) return;
    emit('paginate', url);
};
</script>

<template>
    <Pagination
        v-slot="{ page }"
        :items-per-page="data.per_page"
        :total="data.total"
        :default-page="data.current_page"
    >
        <PaginationContent v-slot="{ items }">
            <PaginationPrevious
                :disabled="data.current_page === 1 || isLoading"
                @click="handleUrlClick(data.prev_page_url)"
            />

            <template v-for="(item, index) in items">
                <PaginationItem
                    v-if="item.type === 'page'"
                    :key="`page-${item.value}`"
                    :value="item.value"
                    :is-active="item.value === data.current_page"
                    @click="handlePageClick(item.value)"
                >
                    {{ item.value }}
                </PaginationItem>
                <PaginationEllipsis v-else :key="`ellipsis-${index}`" />
            </template>

            <PaginationNext
                :disabled="data.current_page === data.last_page || isLoading"
                @click="handleUrlClick(data.next_page_url)"
            />
        </PaginationContent>
    </Pagination>
</template>
