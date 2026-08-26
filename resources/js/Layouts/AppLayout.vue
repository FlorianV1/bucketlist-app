<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import { computed, ref, watch, watchEffect } from 'vue';
import AmbientBackground from '../Components/AmbientBackground.vue';
import BottomNav from '../Components/BottomNav.vue';
import CelebrationOverlay from '../Components/CelebrationOverlay.vue';

const props = defineProps({
    title: { type: String, default: null },
    // Ambient palette used when the user picked the "dynamic" theme.
    context: { type: String, default: 'golden' },
});

const page = usePage();

const theme = computed(() => {
    const chosen = page.props.auth.user?.theme ?? 'golden';

    return chosen === 'dynamic' ? props.context : chosen;
});

watchEffect(() => {
    document.documentElement.dataset.theme = theme.value;
});

const toast = ref(null);
let toastTimer = null;

const celebration = ref(null);

watch(
    () => page.props.flash,
    (flash) => {
        if (flash?.status) {
            toast.value = flash.status;
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => (toast.value = null), 3200);
        }

        if (flash?.celebrate) {
            celebration.value = flash.celebrate;
        }
    },
    { immediate: true },
);
</script>

<template>
    <Head :title="title" />
    <AmbientBackground />

    <div class="min-h-screen pb-36">
        <slot name="top" />
        <main class="mx-auto w-full max-w-md px-5 pt-4">
            <slot />
        </main>
    </div>

    <BottomNav />

    <Transition
        enter-active-class="transition duration-300 ease-out"
        enter-from-class="translate-y-3 opacity-0"
        leave-active-class="transition duration-300 ease-in"
        leave-to-class="translate-y-3 opacity-0"
    >
        <div v-if="toast" class="pointer-events-none fixed inset-x-0 bottom-24 z-40 flex justify-center px-6">
            <p class="glass-strong rounded-full px-5 py-2.5 text-sm font-semibold text-ink">{{ toast }}</p>
        </div>
    </Transition>

    <CelebrationOverlay v-if="celebration" :celebrate="celebration" @close="celebration = null" />
</template>
