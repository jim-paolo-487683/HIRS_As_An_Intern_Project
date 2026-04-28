<script setup lang="ts">
import { BaseEdge, getSmoothStepPath, type EdgeProps } from '@vue-flow/core';
import { computed } from 'vue';

const props = defineProps<EdgeProps>();

// Path calculation with a smooth radius for a professional feel
const path = computed(() => getSmoothStepPath({ 
    ...props, 
    borderRadius: 24 
}));
</script>

<template>
    <BaseEdge 
        :path="path[0]" 
        :style="{ strokeWidth: 2.5 }" 
        class="custom-edge"
    />
</template>

<style scoped>
.custom-edge {
    /* Light Mode Color */
    stroke: #cbd5e1; /* slate-300 */
    stroke-dasharray: 8;
    animation: flow 30s linear infinite;
    transition: stroke 0.3s ease;
}

/* Dark Mode Color Override */
:global(.dark) .custom-edge {
    stroke: #334155; /* slate-700 */
    stroke-opacity: 0.8;
}

/* Optional: Highlight edge when the parent node is hovered */
:global(.vue-flow__edge.selected) .custom-edge {
    stroke: #6366f1; /* indigo-500 */
    stroke-width: 3.5;
    stroke-dasharray: none;
}

@keyframes flow {
    from {
        stroke-dashoffset: 100;
    }
    to {
        stroke-dashoffset: 0;
    }
}
</style>