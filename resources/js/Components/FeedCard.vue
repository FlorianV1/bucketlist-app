<script setup>
import { Link } from '@inertiajs/vue3';
import { timeAgo } from '../lib/utils';
import AppIcon from './AppIcon.vue';
import AvatarBubble from './AvatarBubble.vue';
import CategoryChip from './CategoryChip.vue';

defineProps({
    item: { type: Object, required: true },
});
</script>

<template>
    <div class="glass rounded-3xl p-4">
        <div class="flex items-center gap-3">
            <Link :href="`/u/${item.user.username}`">
                <AvatarBubble :name="item.user.name" :url="item.user.avatar_url" :size="40" />
            </Link>
            <div class="min-w-0 flex-1">
                <p class="truncate text-sm text-ink-soft">
                    <Link :href="`/u/${item.user.username}`" class="font-semibold text-ink hover:underline">
                        {{ item.user.name }}
                    </Link>
                    completed a dream
                </p>
                <p class="text-xs text-ink-faint">{{ timeAgo(item.completed_at) }}</p>
            </div>
            <span class="flex h-8 w-8 items-center justify-center rounded-full text-on-accent" style="background: linear-gradient(135deg, var(--accent), var(--accent-soft))">
                <AppIcon name="check" :size="16" />
            </span>
        </div>
        <p class="font-display mt-3 text-lg font-semibold text-ink">{{ item.title }}</p>
        <p v-if="item.memory?.story" class="mt-1.5 line-clamp-3 text-sm leading-relaxed text-ink-soft">
            “{{ item.memory.story }}”
        </p>
        <div class="mt-3 flex items-center gap-2">
            <CategoryChip :category="item.category" />
            <span v-if="item.location" class="inline-flex items-center gap-1 text-xs text-ink-faint">
                <AppIcon name="map-pin" :size="12" />
                {{ item.location }}
            </span>
        </div>
    </div>
</template>
