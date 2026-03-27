<script setup>
import {Head, Link} from "@inertiajs/vue3"

    defineProps({
        path: String,
        home: String,
    })
</script>

<Head title="404" />
<template>
    <div class="text-center">
        <h1>
            404
        </h1>

        <p>
            The page
            <strong>{{ path }}</strong>
            not found.
        </p>

        <p>
            The above error occurred while the Web server was processing your request.<br/>
            Please contact us if you think this is a server error. Thank you.
        </p>

        <p>
            <Link :href="home">Go Back Home</Link>
        </p>
    </div>
</template>

<style scoped>

</style>
