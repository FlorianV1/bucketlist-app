<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import AppIcon from './AppIcon.vue';

const page = usePage();

const tabs = [
    { href: '/dashboard', icon: 'home', label: 'Home' },
    { href: '/items', icon: 'list', label: 'My List' },
    { href: '/items/create', icon: 'plus', label: 'Add', accent: true },
    { href: '/discover', icon: 'compass', label: 'Discover' },
    { href: '/friends', icon: 'users', label: 'Friends' },
];

const isActive = (href) => {
    const path = page.url.split('?')[0];

    if (href === '/items') return path === '/items' || (path.startsWith('/items/') && path !== '/items/create');
    if (href === '/items/create') return path === '/items/create';

    return path === href || path.startsWith(`${href}/`);
};
</script>

<template>
    <nav class="pointer-events-none fixed inset-x-0 bottom-0 z-40 flex justify-center pb-[max(1rem,env(safe-area-inset-bottom))]">
        <div class="glass-strong pointer-events-auto flex items-center gap-1 rounded-full px-3 py-2">
            <template v-for="tab in tabs" :key="tab.href">
                <Link
                    v-if="tab.accent"
                    :href="tab.href"
                    class="mx-1 -mt-7 flex h-14 w-14 items-center justify-center rounded-full text-on-accent shadow-lg transition-transform duration-300 hover:-translate-y-0.5 active:scale-95"
                    style="background: linear-gradient(135deg, var(--accent), var(--accent-soft)); box-shadow: 0 12px 28px -8px color-mix(in srgb, var(--accent) 70%, transparent)"
                    :aria-label="tab.label"
                >
                    <AppIcon name="plus" :size="26" />
                </Link>
                <Link
                    v-else
                    :href="tab.href"
                    class="relative flex h-11 w-14 flex-col items-center justify-center rounded-full transition-colors"
                    :class="isActive(tab.href) ? 'text-accent' : 'text-ink-faint hover:text-ink-soft'"
                    :aria-label="tab.label"
                >
                    <AppIcon :name="tab.icon" :size="22" />
                    <span
                        v-if="isActive(tab.href)"
                        class="absolute bottom-1 h-1 w-1 rounded-full bg-accent"
                    />
                </Link>
            </template>
        </div>
    </nav>
</template>
