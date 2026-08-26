<script setup>
import { usePage } from '@inertiajs/vue3';

defineProps({
    modelValue: { type: String, required: true },
});

defineEmits(['update:modelValue']);

const categories = usePage().props.categories;
</script>

<template>
    <div class="flex flex-wrap gap-2">
        <button
            v-for="category in categories"
            :key="category.value"
            type="button"
            class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-2 text-sm font-semibold transition-all duration-200 active:scale-95"
            :class="
                modelValue === category.value
                    ? 'text-on-accent shadow-md'
                    : 'border border-line bg-surface text-ink-soft hover:bg-surface-strong'
            "
            :style="
                modelValue === category.value
                    ? 'background: linear-gradient(135deg, var(--accent), var(--accent-soft))'
                    : ''
            "
            @click="$emit('update:modelValue', category.value)"
        >
            <span>{{ category.emoji }}</span>
            {{ category.label }}
        </button>
    </div>
</template>
