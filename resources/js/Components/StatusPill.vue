<script setup>
import AppIcon from './AppIcon.vue';

defineProps({
    status: { type: String, required: true },
});

const META = {
    dreaming: { label: 'Dreaming', icon: 'sparkles' },
    planned: { label: 'Planned', icon: 'calendar' },
    completed: { label: 'Done', icon: 'check' },
};
</script>

<template>
    <span
        v-if="status === 'completed'"
        class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-bold text-on-accent"
        style="background: linear-gradient(135deg, var(--accent), var(--accent-soft))"
    >
        <AppIcon :name="META.completed.icon" :size="13" />
        {{ META.completed.label }}
    </span>
    <span
        v-else
        class="inline-flex items-center gap-1 rounded-full border border-line bg-surface px-2.5 py-1 text-xs font-semibold text-ink-soft"
    >
        <AppIcon :name="META[status]?.icon ?? 'sparkles'" :size="13" />
        {{ META[status]?.label ?? status }}
    </span>
</template>
