<script setup>
import { Head } from '@inertiajs/vue3';

defineProps({
    user:String
})

</script>
<template>
     <Head :title="`| ${$page.component}`" />
    <div>
        <h1>About Page {{ user }}</h1>
    </div>
</template>