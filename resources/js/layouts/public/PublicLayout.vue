<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { home } from '@/routes';
import { Link } from '@inertiajs/vue3';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div class="flex min-h-screen flex-col bg-background text-foreground">
        <!-- Header -->
        <header class="border-b bg-card">
            <div
                class="container mx-auto flex items-center justify-between px-6 py-4"
            >
                <!-- Logo + Name -->
                <div class="flex items-center gap-3">
                    <AppLogoIcon class="size-7 text-primary" />
                    <Link :href="home()" class="text-lg font-semibold">
                        BridgeHRS
                    </Link>
                </div>

                <!-- Nav -->
                <nav class="hidden gap-6 text-sm font-medium sm:flex">
                    <Link href="/login" class="transition hover:text-primary">
                        Login
                    </Link>
                </nav>
            </div>
        </header>

        <!-- Title + Description -->
        <section
            class="container mx-auto mt-12 mb-10 max-w-3xl px-6 text-center"
        >
            <h1 class="text-3xl font-semibold tracking-tight">
                {{ title }}
            </h1>
            <p class="mt-2 text-sm text-muted-foreground">
                {{ description }}
            </p>
        </section>

        <!-- Page content -->
        <main class="container mx-auto flex-1 px-6">
            <slot />
        </main>

        <!-- Footer -->
        <footer
            class="mt-16 border-t bg-card py-6 text-center text-xs text-muted-foreground"
        >
            © {{ new Date().getFullYear() }} BridgeHRS. All rights reserved.
        </footer>
    </div>
</template>
