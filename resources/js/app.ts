import '../css/app.css';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import type { DefineComponent } from 'vue';
import { createApp, h } from 'vue';
import { initializeTheme } from './composables/useAppearance';
import PrimeVue from 'primevue/config';
import Aura from '@primeuix/themes/aura';
import ToastService from 'primevue/toastservice';
import Toast from 'primevue/toast';
import UpdateENV from './pages/UpdateENV.vue';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

 const app = createApp({});
app.component('updateENV', UpdateENV);
app.mount('#updateENV');
createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: (name) =>
        resolvePageComponent(
            `./pages/${name}.vue`,
            import.meta.glob<DefineComponent>('./pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ToastService)
         .use(PrimeVue, {
                                      theme: {
                             preset: Aura,
                             options: {
                                 darkModeSelector: '.dark', 
                                 // cssLayer: {
                                 //     name: 'primevue',
                                 //     order: 'primevue,tailwind-base, tailwind-utilities',
                                 // },
                             },
                         },
                                 })
                                 .mount(el);
                         },
             progress: {
                 color: '#4B5563',
             },
});

// This will set light / dark mode on page load...
initializeTheme();
