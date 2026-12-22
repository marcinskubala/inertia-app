<script setup>
import { computed } from 'vue'
import { Head, Link } from '@inertiajs/vue3'

const props = defineProps({
    status: {
        type: Number,
        required: true,
    },
})

const errors = {
    403: {
        title: 'Forbidden',
        description: 'You do not have permission to access this page.',
    },
    404: {
        title: 'Page not found',
        description: 'The page you are looking for could not be found.',
    },
    500: {
        title: 'Server error',
        description: 'Something went wrong. Please try again later.',
    },
    503: {
        title: 'Service unavailable',
        description: 'The application is temporarily unavailable. Please try again later.',
    },
}

const error = computed(() => errors[props.status] ?? {
    title: 'Error',
    description: 'The request could not be completed.',
})
</script>

<template>
    <Head :title="`${status} ${error.title}`" />

    <div class="text-center">
        <h1>{{ status }}</h1>
        <h2>{{ error.title }}</h2>
        <p>{{ error.description }}</p>
        <p>
            <Link href="/">Go Back Home</Link>
        </p>
    </div>
</template>
