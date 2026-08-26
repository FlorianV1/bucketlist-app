<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { watchEffect } from 'vue';
import AmbientBackground from '../Components/AmbientBackground.vue';

const props = defineProps({
    title: { type: String, default: null },
    theme: { type: String, default: 'golden' },
});

watchEffect(() => {
    document.documentElement.dataset.theme = props.theme;
});
</script>

<template>
    <Head :title="title" />
    <AmbientBackground />

    <div class="flex min-h-screen flex-col items-center px-6 py-10">
        <Link href="/" class="font-display text-2xl font-semibold text-ink italic">
            Bucketlist<span class="text-accent">.</span>
        </Link>
        <div class="flex w-full flex-1 flex-col items-center justify-center">
            <slot />
        </div>
    </div>
</template>
