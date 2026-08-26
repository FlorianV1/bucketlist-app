<script setup>
defineProps({
    value: { type: [String, Number], required: true },
    label: { type: String, required: true },
});
</script>

<template>
    <div class="glass rounded-2xl px-4 py-3.5 text-center">
        <p class="font-display text-2xl font-semibold text-ink">{{ value }}</p>
        <p class="mt-0.5 text-xs font-medium tracking-wide text-ink-soft">{{ label }}</p>
    </div>
</template>
