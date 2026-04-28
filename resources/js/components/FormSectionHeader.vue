<script setup lang="ts">
import type { Component } from 'vue';

defineProps<{
  title: string;
  description: string;
  icon: Component;
}>();
</script>

<template>
  <div class="flex items-center gap-3 rounded-xl border bg-muted/30 px-4 py-3">
    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-primary/10 text-primary">
      <component :is="icon" class="h-4 w-4" />
    </div>
    <div class="flex flex-col">
      <h3 class="text-sm font-semibold text-gray-800">{{ title }}</h3>
      <span class="text-xs text-muted-foreground">{{ description }}</span>
    </div>
  </div>
</template>