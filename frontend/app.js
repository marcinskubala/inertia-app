import {createInertiaApp} from '@inertiajs/vue3'
import DefaultLayout from '@/layout/layout.vue'

createInertiaApp({
    layout: () => DefaultLayout,
    http: {
        xsrfCookieName: 'XSRF-TOKEN',
        xsrfHeaderName: 'X-CSRF-Token',
    },
})
