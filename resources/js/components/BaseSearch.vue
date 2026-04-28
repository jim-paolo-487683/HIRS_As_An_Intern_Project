<script setup lang="ts">
import { SearchIcon } from 'lucide-vue-next';
import { ref, watch } from 'vue';

const props = defineProps<{
    modelValue: string;
    placeholder?: string;
}>();

const emit = defineEmits(['update:modelValue']);

const searchTerm = ref(props.modelValue || '');

watch(
    () => props.modelValue,
    (v) => (searchTerm.value = v),
);
watch(searchTerm, (v) => emit('update:modelValue', v));
</script>

<template>
    <div class="relative w-full max-w-sm">
        <!-- Icon -->
        <span
            class="absolute inset-y-0 left-3 flex items-center text-muted-foreground"
        >
            <SearchIcon class="h-4 w-4" />
        </span>

        <!-- ShadCN-like Input -->
        <input
            type="text"
            v-model="searchTerm"
            :placeholder="placeholder || 'Search...'"
            class="h-10 w-full rounded-md border border-input pr-3 pl-9 text-sm transition-colors placeholder:text-muted-foreground focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 focus-visible:outline-none"
        />
    </div>
</template>
