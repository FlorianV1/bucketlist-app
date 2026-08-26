<script setup>
import { router } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import TopBar from '../../Components/TopBar.vue';
import AppIcon from '../../Components/AppIcon.vue';
import CategoryChip from '../../Components/CategoryChip.vue';
import { categoryMeta, gradientStyle } from '../../lib/utils';

const props = defineProps({
    discoverItems: { type: Array, required: true },
});

const featured = computed(() => props.discoverItems.filter((item) => item.is_featured));
const rest = computed(() => props.discoverItems.filter((item) => !item.is_featured));

const add = (item) => {
    router.post(`/discover/${item.id}`, {}, { preserveScroll: true });
};
</script>

<template>
    <AppLayout title="Discover" context="golden">
        <template #top>
            <TopBar title="Discover" />
        </template>

        <p class="rise-in -mt-1 mb-5 px-1 text-sm text-ink-soft">
            Dreams other people swear by — take what speaks to you.
        </p>

        <section v-if="featured.length" class="rise-in -mx-5 mb-6">
            <div class="overflow-x-auto px-5 pb-2" style="scrollbar-width: none">
                <div class="flex w-max gap-3">
                    <div
                        v-for="item in featured"
                        :key="item.id"
                        class="relative flex h-52 w-64 shrink-0 flex-col justify-end overflow-hidden rounded-[1.75rem] p-4 shadow-lg"
                        :style="gradientStyle(item.category)"
                    >
                        <span class="absolute top-4 right-4 text-3xl opacity-90">{{ categoryMeta(item.category).emoji }}</span>
                        <div class="absolute inset-0" style="background: linear-gradient(180deg, transparent 25%, rgba(30, 18, 8, 0.62) 100%)" />
                        <div class="relative">
                            <p v-if="item.rarity_note" class="mb-1 text-[10px] font-bold tracking-[0.18em] text-white/80 uppercase">
                                {{ item.rarity_note }}
                            </p>
                            <p class="font-display text-lg leading-snug font-semibold text-white">{{ item.title }}</p>
                            <button
                                type="button"
                                class="mt-2.5 inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3.5 py-1.5 text-xs font-bold text-[#42301f] transition active:scale-95 disabled:opacity-60"
                                :disabled="item.is_added"
                                @click="add(item)"
                            >
                                <AppIcon :name="item.is_added ? 'check' : 'plus'" :size="13" />
                                {{ item.is_added ? 'On your list' : 'Add to my list' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="space-y-2.5">
            <div
                v-for="(item, index) in rest"
                :key="item.id"
                class="glass rise-in flex items-center gap-3.5 rounded-3xl p-4"
                :style="`animation-delay:${Math.min(index * 0.04, 0.35)}s`"
            >
                <div class="relative h-12 w-12 shrink-0 overflow-hidden rounded-xl" :style="gradientStyle(item.category)">
                    <span class="absolute inset-0 flex items-center justify-center text-xl">
                        {{ categoryMeta(item.category).emoji }}
                    </span>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="font-semibold text-ink">{{ item.title }}</p>
                    <p v-if="item.description" class="mt-0.5 line-clamp-1 text-xs text-ink-soft">{{ item.description }}</p>
                    <div class="mt-1 flex flex-wrap items-center gap-1.5">
                        <CategoryChip :category="item.category" />
                        <span v-if="item.season_note" class="text-[11px] font-medium text-accent">{{ item.season_note }}</span>
                    </div>
                </div>
                <button
                    type="button"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full transition active:scale-90"
                    :class="item.is_added ? 'border border-line text-ink-faint' : 'text-on-accent shadow-md'"
                    :style="item.is_added ? '' : 'background: linear-gradient(135deg, var(--accent), var(--accent-soft))'"
                    :disabled="item.is_added"
                    :aria-label="item.is_added ? 'Already on your list' : `Add ${item.title}`"
                    @click="add(item)"
                >
                    <AppIcon :name="item.is_added ? 'check' : 'plus'" :size="18" />
                </button>
            </div>
        </div>
    </AppLayout>
</template>
