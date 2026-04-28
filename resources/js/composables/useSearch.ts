// composables/useSearch.ts
import { router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

interface UseSearchOptions {
    initialValue?: string;
    delay?: number;
    route: string;
}

export function useSearch(options: UseSearchOptions) {
    const { initialValue = '', delay = 500, route: routeName } = options;

    const searchQuery = ref(initialValue);
    const isLoading = ref(false);
    let timeout: number | null = null;

    // Watch search and debounce
    watch(searchQuery, (newValue) => {
        if (timeout !== null) {
            window.clearTimeout(timeout);
        }

        isLoading.value = true;

        timeout = window.setTimeout(() => {
            router.get(
                routeName,
                { search: newValue },
                {
                    preserveState: true,
                    preserveScroll: true,
                    replace: true,
                    onFinish: () => {
                        isLoading.value = false;
                    },
                }
            );
        }, delay);
    });

    return {
        searchQuery,
        isLoading,
    };
}