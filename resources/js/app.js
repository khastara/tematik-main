import './bootstrap';
import 'bootstrap';

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';
import { Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import ClientLayout from '@/Layouts/ClientLayout.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Sidenav from "@/Components/Sidenav/index.vue";
import Breadcrumb from './Components/Breadcrumb.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import TextInput from '@/Components/TextInput.vue';
import stores from "@/store/index";
import VueFeather from 'vue-feather';
import VueSweetalert2 from 'vue-sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';
import MasonryWall from '@yeger/vue-masonry-wall'

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(stores)
            .use(VueSweetalert2)
            .use(ZiggyVue)
            .use(MasonryWall)
            .mixin({
                components: {
                    VueFeather,
                    Sidenav,
                    Breadcrumb,
                    ResponsiveNavLink,
                    TextInput,
                    Head,
                    Link,
                    AuthenticatedLayout,
                    GuestLayout,
                    ClientLayout
                }
            })
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});
