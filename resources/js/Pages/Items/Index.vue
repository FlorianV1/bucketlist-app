<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import TopBar from '../../Components/TopBar.vue';
import ItemCard from '../../Components/ItemCard.vue';
import EmptyState from '../../Components/EmptyState.vue';
import AppIcon from '../../Components/AppIcon.vue';

const props = defineProps({
    items: { type: Object, required: true },
    filters: { type: Object, required: true },
    counts: { type: Object, required: true },
});

const categories = usePage().props.categories;
const list = computed(() => props.items?.data ?? props.items);

const statusTabs = computed(() => [
    { value: null, label: 'All', count: props.counts.all },
    { value: 'dreaming', label: 'Dreaming', count: props.counts.dreaming },
    { value: 'planned', label: 'Planned', count: props.counts.planned },
    { value: 'completed', label: 'Done', count: props.counts.completed },
]);

const applyFilters = (status, category) => {
    router.get(
        '/items',
        {
            ...(status ? { status } : {}),
            ...(category ? { category } : {}),
        },
        { preserveState: true, preserveScroll: true, replace: true },
    );
};
</script>

<template>
    <AppLayout title="My List" context="meadow">
        <template #top>
            <TopBar title="My List">
                <template #actions>
                    <Link
                        href="/memories"
                        class="glass flex h-10 w-10 items-center justify-center rounded-full text-ink-soft transition hover:text-ink"
                        aria-label="Memories"
                    >
                        <AppIcon name="book" :size="18" />
                    </Link>
                </template>
            </TopBar>
        </template>

        <div class="space-y-4">
            <div class="rise-in -mx-5 overflow-x-auto px-5 pb-1" style="scrollbar-width: none">
                <div class="flex w-max gap-2">
                    <button
                        v-for="tab in statusTabs"
                        :key="tab.label"
                        type="button"
                        class="rounded-full px-4 py-2 text-sm font-semibold whitespace-nowrap transition-all active:scale-95"
                        :class="filters.status === tab.value ? 'text-on-accent shadow-md' : 'glass text-ink-soft'"
                        :style="filters.status === tab.value ? 'background: linear-gradient(135deg, var(--accent), var(--accent-soft))' : ''"
                        @click="applyFilters(tab.value, filters.category)"
                    >
                        {{ tab.label }}
                        <span class="opacity-70">· {{ tab.count }}</span>
                    </button>
                </div>
            </div>

            <div class="rise-in -mx-5 overflow-x-auto px-5 pb-1" style="animation-delay: 0.08s; scrollbar-width: none">
                <div class="flex w-max gap-1.5">
                    <button
                        v-for="category in categories"
                        :key="category.value"
                        type="button"
                        class="inline-flex items-center gap-1 rounded-full border px-3 py-1.5 text-xs font-semibold whitespace-nowrap transition-all active:scale-95"
                        :class="filters.category === category.value ? 'border-transparent text-accent' : 'text-ink-faint'"
                        :style="filters.category === category.value ? 'background: color-mix(in srgb, var(--accent) 13%, transparent); border-color: color-mix(in srgb, var(--accent) 35%, transparent)' : 'border-color: var(--line)'"
                        @click="applyFilters(filters.status, filters.category === category.value ? null : category.value)"
                    >
                        {{ category.emoji }} {{ category.label }}
                    </button>
                </div>
            </div>

            <div v-if="list.length" class="space-y-2.5">
                <ItemCard
                    v-for="(item, index) in list"
                    :key="item.id"
                    :item="item"
                    class="rise-in"
                    :style="`animation-delay:${Math.min(index * 0.05, 0.4)}s`"
                />
            </div>

            <EmptyState
                v-else
                class="rise-in"
                :title="counts.all === 0 ? 'Nothing here yet' : 'No dreams match'"
                :sub="counts.all === 0 ? 'Your future favorite memories start as a single item on this list.' : 'Try a different filter — your dreams are still safe.'"
            >
                <Link v-if="counts.all === 0" href="/items/create" class="btn-accent mt-2">
                    <AppIcon name="plus" :size="18" />
                    Add your first dream
                </Link>
            </EmptyState>
        </div>
    </AppLayout>
</template>
