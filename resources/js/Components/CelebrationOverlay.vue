<script setup>
import { onMounted, ref } from 'vue';

defineProps({
    celebrate: { type: Object, required: true },
});

defineEmits(['close']);

// Fire a burst of warm sparks in random directions.
const sparks = ref([]);

onMounted(() => {
    sparks.value = Array.from({ length: 18 }, (_, index) => {
        const angle = (index / 18) * Math.PI * 2 + Math.random() * 0.5;
        const distance = 90 + Math.random() * 130;

        return {
            x: `${Math.cos(angle) * distance}px`,
            y: `${Math.sin(angle) * distance}px`,
            delay: `${Math.random() * 0.35}s`,
            size: 4 + Math.round(Math.random() * 6),
            round: Math.random() > 0.5,
        };
    });
});
</script>

<template>
    <div class="fixed inset-0 z-50 flex items-center justify-center p-6">
        <div
            class="absolute inset-0 backdrop-blur-md"
            style="background: radial-gradient(circle at 50% 45%, color-mix(in srgb, var(--accent-soft) 38%, transparent) 0%, color-mix(in srgb, var(--bg-b) 82%, transparent) 70%)"
            @click="$emit('close')"
        />
        <div
            class="absolute h-64 w-64 rounded-full"
            style="background: radial-gradient(circle, color-mix(in srgb, var(--accent) 35%, transparent) 0%, transparent 70%); animation: glow-pulse 2.2s ease-in-out infinite"
        />
        <span
            v-for="(spark, index) in sparks"
            :key="index"
            class="pointer-events-none absolute"
            :style="`--fly-x:${spark.x};--fly-y:${spark.y};width:${spark.size}px;height:${spark.size}px;border-radius:${spark.round ? '9999px' : '2px'};background:${index % 3 === 0 ? 'var(--accent)' : 'var(--accent-soft)'};animation: spark-fly 1.3s ease-out ${spark.delay} forwards`"
        />

        <div class="glass-strong pop-in relative w-full max-w-sm rounded-[2rem] p-8 text-center">
            <p class="text-xs font-bold tracking-[0.25em] text-accent uppercase">Dream completed</p>
            <p class="font-display mt-3 text-3xl leading-tight font-semibold text-ink italic">
                {{ celebrate.title }}
            </p>
            <p class="mt-3 text-4xl">✨</p>

            <div
                v-if="celebrate.note_to_self"
                class="rise-in mt-5 rounded-2xl border border-line bg-surface p-4 text-left"
                style="animation-delay: 0.5s"
            >
                <p class="text-xs font-bold tracking-wide text-ink-faint uppercase">A note from past you</p>
                <p class="font-display mt-2 text-[15px] leading-relaxed text-ink italic">
                    “{{ celebrate.note_to_self }}”
                </p>
            </div>

            <button type="button" class="btn-accent mt-6 w-full" @click="$emit('close')">
                Keep dreaming
            </button>
        </div>
    </div>
</template>
