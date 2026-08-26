<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import GuestLayout from '../../Layouts/GuestLayout.vue';
import FormField from '../../Components/FormField.vue';
import ThemePicker from '../../Components/ThemePicker.vue';

const form = useForm({
    name: '',
    username: '',
    email: '',
    password: '',
    password_confirmation: '',
    theme: 'golden',
});

const slugifyUsername = () => {
    form.username = form.username
        .toLowerCase()
        .replace(/\s+/g, '-')
        .replace(/[^a-z0-9_-]/g, '');
};

const submit = () => {
    form.post('/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout title="Start your list" :theme="form.theme === 'dynamic' ? 'golden' : form.theme">
        <div class="glass-strong rise-in w-full max-w-md rounded-[2rem] p-7">
            <h1 class="font-display text-3xl font-semibold text-ink">Start your list</h1>
            <p class="mt-1.5 text-sm text-ink-soft">A home for everything you still want to do.</p>

            <form class="mt-7 space-y-4" @submit.prevent="submit">
                <FormField label="Your name" :error="form.errors.name">
                    <input v-model="form.name" type="text" required autofocus class="input-glass" placeholder="Florian" />
                </FormField>

                <FormField
                    label="Username"
                    :error="form.errors.username"
                    hint="Your public handle — lowercase letters, numbers, - and _"
                >
                    <div class="relative">
                        <span class="absolute top-1/2 left-4 -translate-y-1/2 font-semibold text-ink-faint">@</span>
                        <input
                            v-model="form.username"
                            type="text"
                            required
                            class="input-glass pl-9"
                            placeholder="florian"
                            @input="slugifyUsername"
                        />
                    </div>
                </FormField>

                <FormField label="Email" :error="form.errors.email">
                    <input v-model="form.email" type="email" autocomplete="email" required class="input-glass" placeholder="you@example.com" />
                </FormField>

                <FormField label="Password" :error="form.errors.password">
                    <input v-model="form.password" type="password" autocomplete="new-password" required class="input-glass" placeholder="At least 8 characters" />
                </FormField>

                <FormField label="Repeat password" :error="form.errors.password_confirmation">
                    <input v-model="form.password_confirmation" type="password" autocomplete="new-password" required class="input-glass" placeholder="Same again" />
                </FormField>

                <div>
                    <p class="mb-2 px-1 text-sm font-semibold text-ink">Pick your vibe</p>
                    <ThemePicker v-model="form.theme" />
                </div>

                <button type="submit" class="btn-accent w-full text-base" :disabled="form.processing">
                    {{ form.processing ? 'Creating…' : 'Create my list' }}
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-ink-soft">
                Already dreaming here?
                <Link href="/login" class="font-semibold text-accent hover:underline">Sign in</Link>
            </p>
        </div>
    </GuestLayout>
</template>
