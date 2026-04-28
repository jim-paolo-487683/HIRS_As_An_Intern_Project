<script setup lang="ts">
import { watchEffect } from "vue"
import { usePage } from "@inertiajs/vue3"
import { useRolePermissionFeatureViewer } from "@/lib/use-role-permission-viewer"; 
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import type { BreadcrumbItemType } from '@/types';

interface Props {
    breadcrumbs?: BreadcrumbItemType[];
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});

const page = usePage<any>()
const store = useRolePermissionFeatureViewer()


watchEffect(() => {
  const user = page.props.auth?.user
  if (user) {
    store.setUser(user)
  }
})
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs" >
        <slot  />
    </AppLayout>
</template>
