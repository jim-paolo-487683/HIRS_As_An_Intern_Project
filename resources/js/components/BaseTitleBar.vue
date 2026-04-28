<script setup lang="ts">
const props = defineProps<{
    title: string;
    subtitle: string;
}>();
</script>
<template>
    <div class="px-8 py-4">
        <h2 class="text-lg font-semibold text-gray-800">{{ props.title }}</h2>
        <p class="text-xs text-muted-foreground">{{ props.subtitle }}</p>
    </div>
</template>
