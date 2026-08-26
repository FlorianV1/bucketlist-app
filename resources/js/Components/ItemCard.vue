<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { categoryMeta, countdownLabel, formatEuro, gradientStyle } from '../lib/utils';
import AppIcon from './AppIcon.vue';
import StatusPill from './StatusPill.vue';

const props = defineProps({
    item: { type: Object, required: true },
    linkable: { type: Boolean, default: true },
});

const meta = computed(() => categoryMeta(props.item.category));
const countdown = computed(() =>
    props.item.status === 'planned' ? countdownLabel(props.item.days_until) : null,
);
const milestoneSummary = computed(() => {
    const total = props.item.milestones_total ?? props.item.milestones?.length;

    if (!total) return null;

    const done = props.item.milestones_done ?? props.item.milestones?.filter((m) => m.is_done).length ?? 0;

    return `${done}/${total}`;
});
</script>

<template>
    <component
        :is="linkable ? Link : 'div'"
        :href="linkable ? `/items/${item.id}` : undefined"
        class="glass block rounded-3xl p-3 transition duration-300"
        :class="linkable ? 'hover:-translate-y-0.5 hover:shadow-xl active:scale-[0.99]' : ''"
    >
        <div class="flex items-center gap-3.5">
            <div
                class="relative h-[4.5rem] w-[4.5rem] shrink-0 overflow-hidden rounded-2xl"
                :style="item.cover_url ? '' : gradientStyle(item.category)"
            >
                <img
                    v-if="item.cover_url"
                    :src="item.cover_url"
                    :alt="item.title"
                    class="h-full w-full object-cover"
                />
                <span v-else class="absolute inset-0 flex items-center justify-center text-2xl">
                    {{ meta.emoji }}
                </span>
            </div>
            <div class="min-w-0 flex-1">
                <p
                    class="truncate font-semibold text-ink"
                    :class="item.status === 'completed' ? 'opacity-70' : ''"
                >
                    {{ item.title }}
                </p>
                <p v-if="item.location" class="mt-0.5 flex items-center gap-1 truncate text-xs text-ink-faint">
                    <AppIcon name="map-pin" :size="12" />
                    {{ item.location }}
                </p>
                <div class="mt-1.5 flex flex-wrap items-center gap-1.5">
                    <StatusPill :status="item.status" />
                    <span
                        v-if="countdown"
                        class="inline-flex items-center gap-1 rounded-full bg-accent/10 px-2 py-1 text-xs font-semibold text-accent"
                    >
                        <AppIcon name="calendar" :size="12" />
                        {{ countdown }}
                    </span>
                    <span
                        v-if="milestoneSummary"
                        class="inline-flex items-center gap-1 rounded-full border border-line px-2 py-1 text-xs font-medium text-ink-faint"
                    >
                        <AppIcon name="flag" :size="12" />
                        {{ milestoneSummary }}
                    </span>
                    <span
                        v-if="item.budget_target"
                        class="inline-flex items-center gap-1 rounded-full border border-line px-2 py-1 text-xs font-medium text-ink-faint"
                    >
                        <AppIcon name="wallet" :size="12" />
                        {{ formatEuro(item.budget_saved) }} / {{ formatEuro(item.budget_target) }}
                    </span>
                </div>
            </div>
            <AppIcon v-if="linkable" name="chevron-right" :size="18" class="shrink-0 text-ink-faint" />
        </div>
    </component>
</template>
