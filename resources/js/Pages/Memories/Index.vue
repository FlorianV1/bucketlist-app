<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import TopBar from '../../Components/TopBar.vue';
import EmptyState from '../../Components/EmptyState.vue';
import CategoryChip from '../../Components/CategoryChip.vue';
import PhotoStrip from '../../Components/PhotoStrip.vue';
import AppIcon from '../../Components/AppIcon.vue';
import { categoryMeta, formatDate, gradientStyle } from '../../lib/utils';

const props = defineProps({
    items: { type: Object, required: true },
});

const list = computed(() => props.items?.data ?? props.items);

const byYear = computed(() => {
    const groups = new Map();

    for (const item of list.value) {
        const year = new Date(item.completed_at ?? item.memory?.completed_on).getFullYear();

        if (!groups.has(year)) groups.set(year, []);
        groups.get(year).push(item);
    }

    return [...groups.entries()].sort((a, b) => b[0] - a[0]);
});
</script>

<template>
    <AppLayout title="Memories" context="lavender">
        <template #top>
            <TopBar title="Memories" />
        </template>

        <p class="rise-in -mt-1 mb-5 px-1 text-sm text-ink-soft">
            Your life museum — every dream you’ve made real.
        </p>

        <div v-if="byYear.length" class="space-y-8">
            <section v-for="([year, yearItems], groupIndex) in byYear" :key="year" class="rise-in" :style="`animation-delay:${groupIndex * 0.1}s`">
                <div class="mb-3 flex items-baseline gap-3 px-1">
                    <h2 class="font-display text-3xl font-semibold text-ink italic">{{ year }}</h2>
                    <p class="text-xs font-semibold tracking-wide text-ink-faint uppercase">
                        {{ yearItems.length }} {{ yearItems.length === 1 ? 'dream' : 'dreams' }} completed
                    </p>
                </div>

                <div class="space-y-3">
                    <Link
                        v-for="item in yearItems"
                        :key="item.id"
                        :href="`/items/${item.id}`"
                        class="glass block rounded-3xl p-4 transition duration-300 hover:-translate-y-0.5 hover:shadow-xl active:scale-[0.99]"
                    >
                        <div class="flex items-center gap-3">
                            <div class="relative h-14 w-14 shrink-0 overflow-hidden rounded-2xl" :style="item.cover_url ? '' : gradientStyle(item.category)">
                                <img v-if="item.cover_url" :src="item.cover_url" alt="" class="h-full w-full object-cover" />
                                <span v-else class="absolute inset-0 flex items-center justify-center text-xl">
                                    {{ categoryMeta(item.category).emoji }}
                                </span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="font-display truncate font-semibold text-ink">{{ item.title }}</p>
                                <p class="mt-0.5 flex items-center gap-1 text-xs text-ink-faint">
                                    <AppIcon name="calendar" :size="12" />
                                    {{ formatDate(item.memory?.completed_on ?? item.completed_at) }}
                                </p>
                            </div>
                            <CategoryChip :category="item.category" :show-label="false" />
                        </div>
                        <p v-if="item.memory?.story" class="mt-3 line-clamp-3 text-sm leading-relaxed text-ink-soft">
                            “{{ item.memory.story }}”
                        </p>
                        <PhotoStrip v-if="item.memory?.photo_urls?.length" :urls="item.memory.photo_urls" class="mt-3" @click.prevent />
                    </Link>
                </div>
            </section>
        </div>

        <EmptyState
            v-else
            class="rise-in"
            icon="book"
            title="No memories yet"
            sub="The first completed dream starts your museum. It’s closer than you think."
        >
            <Link href="/items" class="btn-accent mt-2">Go to my list</Link>
        </EmptyState>
    </AppLayout>
</template>
