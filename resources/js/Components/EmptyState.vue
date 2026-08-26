<script setup>
import AppIcon from './AppIcon.vue';

defineProps({
    icon: { type: String, default: 'sparkles' },
    title: { type: String, required: true },
    sub: { type: String, default: null },
});
</script>

<template>
    <div class="glass flex flex-col items-center gap-3 rounded-3xl px-6 py-10 text-center">
        <span
            class="flex h-14 w-14 items-center justify-center rounded-full text-accent"
            style="background: color-mix(in srgb, var(--accent) 12%, transparent)"
        >
            <AppIcon :icon="icon" :name="icon" :size="26" />
        </span>
        <p class="font-display text-lg font-semibold text-ink">{{ title }}</p>
        <p v-if="sub" class="max-w-xs text-sm text-ink-soft">{{ sub }}</p>
        <slot />
    </div>
</template>
