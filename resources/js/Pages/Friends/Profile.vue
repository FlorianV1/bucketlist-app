<script setup>
import { computed } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import TopBar from '../../Components/TopBar.vue';
import AvatarBubble from '../../Components/AvatarBubble.vue';
import FollowButton from '../../Components/FollowButton.vue';
import ProgressRing from '../../Components/ProgressRing.vue';
import ItemCard from '../../Components/ItemCard.vue';
import EmptyState from '../../Components/EmptyState.vue';

const props = defineProps({
    profile: { type: Object, required: true },
    stats: { type: Object, required: true },
    items: { type: Object, required: true },
    isFollowing: { type: Boolean, required: true },
    isSelf: { type: Boolean, required: true },
});

const list = computed(() => props.items?.data ?? props.items);
const completedItems = computed(() => list.value.filter((item) => item.status === 'completed'));
const dreamingItems = computed(() => list.value.filter((item) => item.status !== 'completed'));
</script>

<template>
    <AppLayout :title="profile.name" context="lavender">
        <template #top>
            <TopBar back="/friends" :show-avatar="false" />
        </template>

        <div class="space-y-6">
            <section class="glass rise-in rounded-[2rem] p-6 text-center">
                <AvatarBubble :name="profile.name" :url="profile.avatar_url" :size="76" class="mx-auto" />
                <h1 class="font-display mt-3 text-2xl font-semibold text-ink">{{ profile.name }}</h1>
                <p class="text-sm text-ink-faint">@{{ profile.username }}</p>
                <p v-if="profile.bio" class="mx-auto mt-2 max-w-xs text-sm text-ink-soft">{{ profile.bio }}</p>

                <div class="mt-4 flex items-center justify-center gap-5 text-xs text-ink-soft">
                    <span><strong class="text-ink">{{ profile.followers_count }}</strong> followers</span>
                    <span><strong class="text-ink">{{ profile.following_count }}</strong> following</span>
                    <span>joined {{ profile.joined }}</span>
                </div>

                <div v-if="!isSelf" class="mt-4 flex justify-center">
                    <FollowButton :username="profile.username" :is-following="isFollowing" />
                </div>

                <div class="mt-5 flex items-center justify-center gap-6">
                    <ProgressRing :percent="stats.progress_percent" :size="88" :stroke="9">
                        <p class="font-display text-xl font-semibold text-ink">{{ stats.progress_percent }}%</p>
                    </ProgressRing>
                    <div class="text-left text-sm text-ink-soft">
                        <p><strong class="font-display text-lg text-ink">{{ stats.completed }}</strong> completed</p>
                        <p class="mt-1"><strong class="font-display text-lg text-ink">{{ stats.total }}</strong> shared dreams</p>
                    </div>
                </div>
            </section>

            <section v-if="completedItems.length" class="rise-in" style="animation-delay: 0.1s">
                <h2 class="font-display mb-2.5 px-1 text-lg font-semibold text-ink">Lived ✨</h2>
                <div class="space-y-2.5">
                    <ItemCard v-for="item in completedItems" :key="item.id" :item="item" />
                </div>
            </section>

            <section v-if="dreamingItems.length" class="rise-in" style="animation-delay: 0.16s">
                <h2 class="font-display mb-2.5 px-1 text-lg font-semibold text-ink">Still dreaming</h2>
                <div class="space-y-2.5">
                    <ItemCard v-for="item in dreamingItems" :key="item.id" :item="item" />
                </div>
            </section>

            <EmptyState
                v-if="!list.length"
                icon="lock"
                title="Nothing shared yet"
                :sub="`${profile.name.split(' ')[0]} keeps their dreams private for now.`"
            />
        </div>
    </AppLayout>
</template>
