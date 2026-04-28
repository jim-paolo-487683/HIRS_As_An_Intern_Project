<script setup lang="ts">
import type { HTMLAttributes } from "vue"
import { cn } from "@/lib/utils"

const props = defineProps<{
  class?: HTMLAttributes["class"]
}>()
</script>

<template>
  <div class="relative w-full overflow-auto rounded-md border">
    <table :class="cn('w-full caption-bottom text-sm [&_th]:px-6 [&_th]:py-3 [&_th]:text-left [&_th]:align-middle [&_td]:px-6 [&_td]:py-3 [&_td]:align-middle', props.class)">
      <slot />
    </table>
  </div>
</template>
