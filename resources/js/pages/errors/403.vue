<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
  status: Number,
  message: String
});

const goBack = () => {
  window.history.back();
};
</script>

<template>
  <Head title="Access Denied" />

  <AppLayout>
    <div class="flex justify-center items-center min-h-[70vh] p-6">
      <Card class="max-w-lg w-full shadow-lg border border-gray-200">
        <CardHeader class="text-center">
          <CardTitle class="text-5xl text-rose-600 font-bold">
            {{ status }}
          </CardTitle>
          <CardDescription class="mt-2 text-gray-700 text-lg">
            {{ message }}
          </CardDescription>
        </CardHeader>
        <CardContent class="flex justify-center mt-6">
          <Button
            variant="default"
            class="bg-gradient-to-r from-[#349083] to-[#e3ea4e] hover:from-[#2d7b73] hover:to-[#dbe14b]"
            @click="goBack"
          >
            Go Back
          </Button>
        </CardContent>
      </Card>
    </div>
  </AppLayout>
</template>
