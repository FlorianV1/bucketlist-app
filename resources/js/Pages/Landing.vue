<script setup>
import { Link } from '@inertiajs/vue3';
import GuestLayout from '../Layouts/GuestLayout.vue';
import AppIcon from '../Components/AppIcon.vue';

const steps = [
    {
        icon: 'sparkles',
        title: 'Dream it',
        text: 'Capture the things you truly want to do in life — from tiny wishes to wild adventures.',
    },
    {
        icon: 'flag',
        title: 'Do it',
        text: 'Turn dreams into plans with target dates, milestones and a savings goal.',
    },
    {
        icon: 'book',
        title: 'Remember it',
        text: 'Every completed dream becomes a memory with photos and your story.',
    },
];
</script>

<template>
    <GuestLayout title="Your life’s list">
        <div class="w-full max-w-md">
            <div class="rise-in text-center">
                <p class="text-xs font-bold tracking-[0.3em] text-accent uppercase">Your life’s list</p>
                <h1 class="font-display mt-4 text-5xl leading-[1.05] font-semibold text-ink">
                    Someday <em class="text-accent italic">starts</em> today.
                </h1>
                <p class="mx-auto mt-4 max-w-sm text-[15px] leading-relaxed text-ink-soft">
                    The warm little home for your bucket list. Dream it, plan it, do it — then keep the
                    memory forever.
                </p>
            </div>

            <div class="mt-9 space-y-3">
                <div
                    v-for="(step, index) in steps"
                    :key="step.title"
                    class="glass rise-in flex items-start gap-4 rounded-3xl p-5"
                    :style="`animation-delay:${0.15 + index * 0.12}s`"
                >
                    <span
                        class="mt-0.5 flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-accent"
                        style="background: color-mix(in srgb, var(--accent) 12%, transparent)"
                    >
                        <AppIcon :name="step.icon" :size="22" />
                    </span>
                    <div>
                        <p class="font-display text-lg font-semibold text-ink">{{ step.title }}</p>
                        <p class="mt-1 text-sm leading-relaxed text-ink-soft">{{ step.text }}</p>
                    </div>
                </div>
            </div>

            <div class="rise-in mt-9 space-y-3" style="animation-delay: 0.55s">
                <Link href="/register" class="btn-accent w-full text-base">
                    Start your list — it’s free
                    <AppIcon name="arrow-right" :size="18" />
                </Link>
                <Link href="/login" class="btn-ghost w-full text-base">I already have a list</Link>
            </div>

            <p class="rise-in mt-8 text-center text-xs text-ink-faint" style="animation-delay: 0.7s">
                Private by default · Share only what you choose
            </p>
        </div>
    </GuestLayout>
</template>
