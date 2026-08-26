<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import AppIcon from './AppIcon.vue';
import AvatarBubble from './AvatarBubble.vue';

defineProps({
    title: { type: String, default: null },
    back: { type: String, default: null },
    showAvatar: { type: Boolean, default: true },
});

const user = usePage().props.auth.user;
</script>

<template>
    <header class="mx-auto flex w-full max-w-md items-center justify-between gap-3 px-5 pt-[max(1.25rem,env(safe-area-inset-top))]">
        <div class="flex min-w-0 items-center gap-3">
            <Link
                v-if="back"
                :href="back"
                class="glass flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-ink-soft transition hover:text-ink"
                aria-label="Back"
            >
                <AppIcon name="chevron-left" :size="20" />
            </Link>
            <h1 v-if="title" class="font-display truncate text-xl font-semibold text-ink">{{ title }}</h1>
            <slot v-else name="title" />
        </div>
        <div class="flex shrink-0 items-center gap-2">
            <slot name="actions" />
            <Link v-if="showAvatar && user" href="/settings" aria-label="Settings">
                <AvatarBubble :name="user.name" :url="user.avatar_url" :size="40" />
            </Link>
        </div>
    </header>
</template>
