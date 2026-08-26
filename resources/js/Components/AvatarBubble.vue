<script setup>
import { initials } from '../lib/utils';

defineProps({
    name: { type: String, required: true },
    url: { type: String, default: null },
    size: { type: Number, default: 40 },
});
</script>

<template>
    <img
        v-if="url"
        :src="url"
        :alt="name"
        class="rounded-full border border-glass object-cover"
        :style="`width:${size}px;height:${size}px;border-color:var(--glass-border)`"
    />
    <span
        v-else
        class="inline-flex items-center justify-center rounded-full font-semibold text-on-accent"
        :style="`width:${size}px;height:${size}px;font-size:${size * 0.38}px;background:linear-gradient(135deg, var(--accent), var(--accent-soft))`"
    >
        {{ initials(name) }}
    </span>
</template>
