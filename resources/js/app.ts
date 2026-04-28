import '../css/app.css';

/* these are necessary styles for vue flow */
import '@vue-flow/core/dist/style.css';

/* this contains the default theme, these are optional styles */
import '@vue-flow/core/dist/theme-default.css';


import { vMaska } from 'maska/vue'; // Specific entry for Vue 3
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import type { DefineComponent } from 'vue';
import { createApp, h } from 'vue';
import { initializeTheme } from './composables/useAppearance';

import PrimeVue from 'primevue/config';
import OrganizationChart from 'primevue/organizationchart';
import { createPinia } from 'pinia'
import piniaPluginPersistedstate from 'pinia-plugin-persistedstate'


import { usePage } from "@inertiajs/vue3";

if (import.meta.env.DEV) {
  // @ts-ignore
  window.usePage = usePage;
}

const appName = import.meta.env.VITE_APP_NAME || 'BridgeHRS';

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: (name) =>
        resolvePageComponent(
            `./pages/${name}.vue`,
            import.meta.glob<DefineComponent>('./pages/**/*.vue'),
        ),
  setup({ el, App, props, plugin }) {
    const vueApp = createApp({ render: () => h(App, props) })

    // --- CREATE ONE PINIA INSTANCE ---
    const pinia = createPinia()
    pinia.use(piniaPluginPersistedstate)

    // --- USE PLUGINS BEFORE MOUNT ---
    vueApp.use(plugin)
    vueApp.use(pinia)
    vueApp.use(PrimeVue)

    vueApp.directive('maska', vMaska);

    vueApp.component('OrgChart', OrganizationChart)

    // --- MOUNT ONLY ONCE ---
    vueApp.mount(el)
},

    progress: {
        color: '#349083',
        includeCSS: true, 
      
    },
});

// This will set light / dark mode on page load...
initializeTheme();
