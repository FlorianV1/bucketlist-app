<script setup>
defineProps({
    label: { type: String, required: true },
    error: { type: String, default: null },
    hint: { type: String, default: null },
    optional: { type: Boolean, default: false },
});
</script>

<template>
    <label class="block">
        <span class="mb-1.5 flex items-baseline justify-between px-1">
            <span class="text-sm font-semibold text-ink">{{ label }}</span>
            <span v-if="optional" class="text-xs text-ink-faint">optional</span>
        </span>
        <slot />
        <span v-if="error" class="mt-1.5 block px-1 text-xs font-medium" style="color: #c0392b">{{ error }}</span>
        <span v-else-if="hint" class="mt-1.5 block px-1 text-xs text-ink-faint">{{ hint }}</span>
    </label>
</template>
