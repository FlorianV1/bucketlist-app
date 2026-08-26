<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppLayout from '../Layouts/AppLayout.vue';
import TopBar from '../Components/TopBar.vue';
import ProgressRing from '../Components/ProgressRing.vue';
import StatTile from '../Components/StatTile.vue';
import ItemCard from '../Components/ItemCard.vue';
import FeedCard from '../Components/FeedCard.vue';
import EmptyState from '../Components/EmptyState.vue';
import AppIcon from '../Components/AppIcon.vue';
import CategoryChip from '../Components/CategoryChip.vue';
import { categoryMeta, countdownLabel, gradientStyle } from '../lib/utils';

const props = defineProps({
    stats: { type: Object, required: true },
    nextUp: { type: Object, default: null },
    recentItems: { type: Object, required: true },
    feed: { type: Object, required: true },
});

const user = usePage().props.auth.user;

const greeting = computed(() => {
    const hour = new Date().getHours();

    if (hour < 6) return 'Still dreaming';
    if (hour < 12) return 'Good morning';
    if (hour < 18) return 'Good afternoon';

    return 'Good evening';
});

const nextUpItem = computed(() => props.nextUp?.data ?? props.nextUp);
const recent = computed(() => props.recentItems?.data ?? props.recentItems);
const feedItems = computed(() => props.feed?.data ?? props.feed);

const nextUpMilestones = computed(() => {
    const milestones = nextUpItem.value?.milestones ?? [];

    return milestones.length
        ? `${milestones.filter((m) => m.is_done).length}/${milestones.length} steps`
        : null;
});
</script>

<template>
    <AppLayout title="Home" context="golden">
        <template #top>
            <TopBar>
                <template #title>
                    <div>
                        <p class="text-sm text-ink-soft">{{ greeting }},</p>
                        <p class="font-display text-2xl leading-tight font-semibold text-ink">{{ user.name }}</p>
                    </div>
                </template>
            </TopBar>
        </template>

        <div class="space-y-6">
            <section class="glass rise-in rounded-[2rem] p-6">
                <div class="flex items-center gap-5">
                    <ProgressRing :percent="stats.progress_percent" :size="124">
                        <p class="font-display text-3xl font-semibold text-ink">{{ stats.progress_percent }}%</p>
                        <p class="text-[11px] font-medium text-ink-faint">of your list</p>
                    </ProgressRing>
                    <div class="flex-1 space-y-2.5">
                        <div>
                            <p class="font-display text-xl font-semibold text-ink">
                                {{ stats.completed }} <span class="text-ink-faint">of</span> {{ stats.total }}
                            </p>
                            <p class="text-xs text-ink-soft">dreams completed</p>
                        </div>
                        <div class="h-px bg-line" />
                        <div>
                            <p class="font-display text-xl font-semibold text-accent">{{ stats.completed_this_year }}</p>
                            <p class="text-xs text-ink-soft">completed this year</p>
                        </div>
                    </div>
                </div>
                <div class="mt-5 grid grid-cols-3 gap-2.5">
                    <StatTile :value="stats.dreaming" label="Dreaming" />
                    <StatTile :value="stats.planned" label="Planned" />
                    <StatTile :value="stats.completed" label="Done" />
                </div>
                <Link
                    v-if="stats.completed"
                    href="/memories"
                    class="mt-4 flex items-center justify-center gap-2 text-sm font-semibold text-accent"
                >
                    <AppIcon name="book" :size="16" />
                    Open your memories
                </Link>
            </section>

            <section v-if="nextUpItem" class="rise-in" style="animation-delay: 0.1s">
                <div class="mb-2.5 flex items-center justify-between px-1">
                    <h2 class="font-display text-lg font-semibold text-ink">Next up</h2>
                    <span
                        v-if="nextUpItem.status === 'planned' && countdownLabel(nextUpItem.days_until)"
                        class="rounded-full bg-accent/10 px-2.5 py-1 text-xs font-bold text-accent"
                    >
                        {{ countdownLabel(nextUpItem.days_until) }}
                    </span>
                </div>
                <Link
                    :href="`/items/${nextUpItem.id}`"
                    class="relative block overflow-hidden rounded-[2rem] shadow-lg transition duration-300 hover:-translate-y-0.5 active:scale-[0.99]"
                >
                    <div class="relative h-48" :style="nextUpItem.cover_url ? '' : gradientStyle(nextUpItem.category)">
                        <img
                            v-if="nextUpItem.cover_url"
                            :src="nextUpItem.cover_url"
                            :alt="nextUpItem.title"
                            class="h-full w-full object-cover"
                        />
                        <span v-else class="absolute top-5 right-5 text-4xl opacity-80">
                            {{ categoryMeta(nextUpItem.category).emoji }}
                        </span>
                        <div class="absolute inset-0" style="background: linear-gradient(180deg, transparent 20%, rgba(30, 18, 8, 0.65) 100%)" />
                        <div class="absolute right-5 bottom-4 left-5">
                            <p class="font-display text-2xl leading-tight font-semibold text-white">{{ nextUpItem.title }}</p>
                            <div class="mt-1.5 flex items-center gap-3 text-xs font-medium text-white/85">
                                <span v-if="nextUpItem.location" class="inline-flex items-center gap-1">
                                    <AppIcon name="map-pin" :size="12" />
                                    {{ nextUpItem.location }}
                                </span>
                                <span v-if="nextUpMilestones" class="inline-flex items-center gap-1">
                                    <AppIcon name="flag" :size="12" />
                                    {{ nextUpMilestones }}
                                </span>
                            </div>
                        </div>
                    </div>
                </Link>
            </section>

            <section v-if="recent.length" class="rise-in" style="animation-delay: 0.18s">
                <div class="mb-2.5 flex items-center justify-between px-1">
                    <h2 class="font-display text-lg font-semibold text-ink">Your dreams</h2>
                    <Link href="/items" class="text-sm font-semibold text-accent">See all</Link>
                </div>
                <div class="space-y-2.5">
                    <ItemCard v-for="item in recent" :key="item.id" :item="item" />
                </div>
            </section>

            <EmptyState
                v-if="!stats.total"
                class="rise-in"
                title="Your list is waiting"
                sub="Add the first thing you’ve always wanted to do — big or small."
            >
                <Link href="/items/create" class="btn-accent mt-2">
                    <AppIcon name="plus" :size="18" />
                    Add your first dream
                </Link>
            </EmptyState>

            <section v-if="feedItems.length" class="rise-in" style="animation-delay: 0.26s">
                <div class="mb-2.5 flex items-center justify-between px-1">
                    <h2 class="font-display text-lg font-semibold text-ink">Friends are living it</h2>
                    <Link href="/friends" class="text-sm font-semibold text-accent">See all</Link>
                </div>
                <div class="space-y-2.5">
                    <FeedCard v-for="item in feedItems" :key="item.id" :item="item" />
                </div>
            </section>
        </div>
    </AppLayout>
</template>
