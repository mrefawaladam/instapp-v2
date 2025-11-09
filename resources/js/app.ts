import './bootstrap';
import '../css/app.css';
import './composables/useApi';

import { createApp, h } from 'vue';
import { createInertiaApp, router } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

// Function to update CSRF token in meta tag
function updateCsrfToken(token: string) {
    let metaTag = document.querySelector('meta[name="csrf-token"]');
    if (!metaTag) {
        metaTag = document.createElement('meta');
        metaTag.setAttribute('name', 'csrf-token');
        document.head.appendChild(metaTag);
    }
    metaTag.setAttribute('content', token);
}

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')) as any,
    setup({ el, App, props, plugin }) {
        // Update CSRF token from Inertia props on initial load
        const csrfToken = (props.initialPage?.props as any)?.csrf_token;
        if (csrfToken && typeof csrfToken === 'string') {
            updateCsrfToken(csrfToken);
        }

        const app = createApp({ render: () => h(App, props) });
        app.use(plugin);

        // Update CSRF token after each Inertia navigation
        router.on('finish', (event: any) => {
            // Get token from the new page props
            const newProps = event?.detail?.page?.props;
            if (newProps?.csrf_token && typeof newProps.csrf_token === 'string') {
                updateCsrfToken(newProps.csrf_token);
            }
        });

        return app.mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});
