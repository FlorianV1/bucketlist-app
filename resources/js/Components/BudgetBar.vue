<script setup>
import { computed } from 'vue';
import { formatEuro } from '../lib/utils';

const props = defineProps({
    saved: { type: Number, default: 0 },
    target: { type: Number, required: true },
});

const percent = computed(() => Math.min(100, Math.round(((props.saved ?? 0) / props.target) * 100)));
</script>

<template>
    <div>
        <div class="flex items-baseline justify-between">
            <p class="text-sm font-semibold text-ink">
                {{ formatEuro(saved) }}
                <span class="font-normal text-ink-faint">of {{ formatEuro(target) }}</span>
            </p>
            <p class="text-xs font-bold text-accent">{{ percent }}%</p>
        </div>
        <div class="mt-2 h-2.5 overflow-hidden rounded-full" style="background: var(--line)">
            <div
                class="h-full rounded-full transition-all duration-700"
                :style="`width:${percent}%;background:linear-gradient(90deg, var(--accent), var(--accent-soft))`"
            />
        </div>
    </div>
</template>
