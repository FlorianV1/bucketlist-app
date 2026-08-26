<script setup>
import { Link, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import TopBar from '../../Components/TopBar.vue';
import AppIcon from '../../Components/AppIcon.vue';
import AvatarBubble from '../../Components/AvatarBubble.vue';
import FollowButton from '../../Components/FollowButton.vue';
import FeedCard from '../../Components/FeedCard.vue';
import EmptyState from '../../Components/EmptyState.vue';

const props = defineProps({
    feed: { type: Object, required: true },
    following: { type: Array, required: true },
    results: { type: Array, required: true },
    q: { type: String, default: '' },
});

const feedItems = computed(() => props.feed?.data ?? props.feed);
const search = ref(props.q);
let searchTimer = null;

watch(search, (value) => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        router.get('/friends', value ? { q: value } : {}, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            only: ['results', 'q'],
        });
    }, 350);
});
</script>

<template>
    <AppLayout title="Friends" context="lavender">
        <template #top>
            <TopBar title="Friends" />
        </template>

        <div class="space-y-6">
            <div class="rise-in relative">
                <AppIcon name="search" :size="18" class="absolute top-1/2 left-4 -translate-y-1/2 text-ink-faint" />
                <input
                    v-model="search"
                    type="search"
                    class="input-glass !pl-11"
                    placeholder="Find people by name or @username"
                />
            </div>

            <section v-if="search && results.length" class="space-y-2.5">
                <div v-for="person in results" :key="person.id" class="glass flex items-center gap-3 rounded-3xl p-3.5">
                    <Link :href="`/u/${person.username}`" class="flex min-w-0 flex-1 items-center gap-3">
                        <AvatarBubble :name="person.name" :url="person.avatar_url" :size="44" />
                        <span class="min-w-0">
                            <span class="block truncate font-semibold text-ink">{{ person.name }}</span>
                            <span class="block truncate text-xs text-ink-faint">
                                @{{ person.username }} · {{ person.public_items_count }} dreams
                            </span>
                        </span>
                    </Link>
                    <FollowButton :username="person.username" :is-following="person.is_following" />
                </div>
            </section>
            <p v-else-if="search" class="glass rounded-3xl p-5 text-center text-sm text-ink-soft">
                Nobody found for “{{ search }}” — invite them to start a list!
            </p>

            <section v-if="following.length" class="rise-in" style="animation-delay: 0.08s">
                <h2 class="font-display mb-2.5 px-1 text-lg font-semibold text-ink">Following</h2>
                <div class="-mx-5 overflow-x-auto px-5 pb-1" style="scrollbar-width: none">
                    <div class="flex w-max gap-3">
                        <Link
                            v-for="friend in following"
                            :key="friend.id"
                            :href="`/u/${friend.username}`"
                            class="glass flex w-24 flex-col items-center gap-2 rounded-3xl p-3.5 text-center transition hover:-translate-y-0.5"
                        >
                            <AvatarBubble :name="friend.name" :url="friend.avatar_url" :size="52" />
                            <span class="w-full truncate text-xs font-semibold text-ink">{{ friend.name.split(' ')[0] }}</span>
                        </Link>
                    </div>
                </div>
            </section>

            <section class="rise-in" style="animation-delay: 0.14s">
                <h2 class="font-display mb-2.5 px-1 text-lg font-semibold text-ink">Recently lived</h2>
                <div v-if="feedItems.length" class="space-y-2.5">
                    <FeedCard v-for="item in feedItems" :key="item.id" :item="item" />
                </div>
                <EmptyState
                    v-else
                    icon="users"
                    title="It’s quiet here"
                    :sub="following.length ? 'Your friends haven’t completed anything lately — maybe nudge them?' : 'Follow people to see the dreams they complete.'"
                />
            </section>
        </div>
    </AppLayout>
</template>
