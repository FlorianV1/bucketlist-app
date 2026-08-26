<script setup>
import { computed, onMounted, ref } from 'vue';

const props = defineProps({
    percent: { type: Number, default: 0 },
    size: { type: Number, default: 132 },
    stroke: { type: Number, default: 11 },
});

const radius = computed(() => (props.size - props.stroke) / 2);
const circumference = computed(() => 2 * Math.PI * radius.value);
const shown = ref(0);

onMounted(() => {
    requestAnimationFrame(() => {
        shown.value = Math.min(100, Math.max(0, props.percent));
    });
});

const dashOffset = computed(() => circumference.value * (1 - shown.value / 100));
const gradientId = `ring-${Math.random().toString(36).slice(2, 8)}`;
</script>

<template>
    <div class="relative inline-flex items-center justify-center" :style="`width:${size}px;height:${size}px`">
        <svg :width="size" :height="size" class="-rotate-90">
            <defs>
                <linearGradient :id="gradientId" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color: var(--accent)" />
                    <stop offset="100%" style="stop-color: var(--accent-soft)" />
                </linearGradient>
            </defs>
            <circle
                :cx="size / 2"
                :cy="size / 2"
                :r="radius"
                fill="none"
                stroke="var(--line)"
                :stroke-width="stroke"
            />
            <circle
                :cx="size / 2"
                :cy="size / 2"
                :r="radius"
                fill="none"
                :stroke="`url(#${gradientId})`"
                :stroke-width="stroke"
                stroke-linecap="round"
                :stroke-dasharray="circumference"
                :stroke-dashoffset="dashOffset"
                style="transition: stroke-dashoffset 1.2s var(--ease-out-soft)"
            />
        </svg>
        <div class="absolute inset-0 flex flex-col items-center justify-center">
            <slot />
        </div>
    </div>
</template>
