import '../css/app.css';
import './bootstrap';

import { createInertiaApp } from '@inertiajs/vue3';
import { createApp, h } from 'vue';
import { ZiggyVue, route } from 'ziggy-js';

window.route = route;

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => {
        // Dynamic imports for all pages
        const pages = import.meta.glob('./Pages/**/*.vue');
        if (!pages[`./Pages/${name}.vue`]) {
            throw new Error(`Page not found: ./Pages/${name}.vue`);
        }
        return pages[`./Pages/${name}.vue`](); // note the ()
    },
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});
