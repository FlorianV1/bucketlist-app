<script setup>
import { usePage } from '@inertiajs/vue3';

defineProps({
    modelValue: { type: String, required: true },
});

defineEmits(['update:modelValue']);

const themes = usePage().props.themes;

const SWATCHES = {
    golden: 'linear-gradient(135deg, #f8eedb 0%, #e9a869 100%)',
    meadow: 'linear-gradient(135deg, #eef0e2 0%, #93a67f 100%)',
    lavender: 'linear-gradient(135deg, #efeaf4 0%, #a99ec6 100%)',
    ember: 'linear-gradient(135deg, #3c2a1e 0%, #7a4520 100%)',
    dynamic: 'conic-gradient(from 200deg, #e9a869, #93a67f, #a99ec6, #7a4520, #e9a869)',
};
</script>

<template>
    <div class="grid grid-cols-1 gap-2.5">
        <button
            v-for="theme in themes"
            :key="theme.value"
            type="button"
            class="glass flex items-center gap-3.5 rounded-2xl p-3.5 text-left transition-all duration-200 active:scale-[0.99]"
            :style="modelValue === theme.value ? 'border-color: var(--accent); box-shadow: 0 0 0 3px color-mix(in srgb, var(--accent) 22%, transparent)' : ''"
            @click="$emit('update:modelValue', theme.value)"
        >
            <span
                class="h-11 w-11 shrink-0 rounded-full border"
                :style="`background:${SWATCHES[theme.value]};border-color:var(--glass-border)`"
            />
            <span class="min-w-0 flex-1">
                <span class="block font-semibold text-ink">{{ theme.label }}</span>
                <span class="block truncate text-xs text-ink-soft">{{ theme.description }}</span>
            </span>
            <span
                v-if="modelValue === theme.value"
                class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-on-accent"
                style="background: linear-gradient(135deg, var(--accent), var(--accent-soft))"
            >
                ✓
            </span>
        </button>
    </div>
</template>
