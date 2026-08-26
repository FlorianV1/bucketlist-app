<script setup>
import { computed } from 'vue';
import { categoryMeta } from '../lib/utils';

const props = defineProps({
    category: { type: String, required: true },
    showLabel: { type: Boolean, default: true },
});

const meta = computed(() => categoryMeta(props.category));
</script>

<template>
    <span
        class="inline-flex items-center gap-1.5 rounded-full border border-line bg-surface px-2.5 py-1 text-xs font-semibold text-ink-soft"
    >
        <span>{{ meta.emoji }}</span>
        <span v-if="showLabel">{{ meta.label }}</span>
    </span>
</template>
