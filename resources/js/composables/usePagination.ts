// composables/usePagination.ts
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';

export function usePagination() {
    const isLoading = ref(false);

    const handlePageChange = (url: string) => {
        if (isLoading.value || !url) return;

        isLoading.value = true;

        router.get(
            url,
            {},
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onFinish: () => {
                    isLoading.value = false;
                },
            }
        );
    };

    return {
        isLoading,
        handlePageChange,
    };
}