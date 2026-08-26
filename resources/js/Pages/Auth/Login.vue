<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import GuestLayout from '../../Layouts/GuestLayout.vue';
import FormField from '../../Components/FormField.vue';

const form = useForm({
    email: '',
    password: '',
    remember: true,
});

const submit = () => {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout title="Welcome back">
        <div class="glass-strong rise-in w-full max-w-md rounded-[2rem] p-7">
            <h1 class="font-display text-3xl font-semibold text-ink">Welcome back</h1>
            <p class="mt-1.5 text-sm text-ink-soft">Your dreams kept the light on for you.</p>

            <form class="mt-7 space-y-4" @submit.prevent="submit">
                <FormField label="Email" :error="form.errors.email">
                    <input
                        v-model="form.email"
                        type="email"
                        autocomplete="email"
                        required
                        autofocus
                        class="input-glass"
                        placeholder="you@example.com"
                    />
                </FormField>

                <FormField label="Password" :error="form.errors.password">
                    <input
                        v-model="form.password"
                        type="password"
                        autocomplete="current-password"
                        required
                        class="input-glass"
                        placeholder="••••••••"
                    />
                </FormField>

                <label class="flex cursor-pointer items-center gap-2.5 px-1 text-sm text-ink-soft">
                    <input v-model="form.remember" type="checkbox" class="h-4 w-4 accent-[var(--accent)]" />
                    Keep me signed in
                </label>

                <button type="submit" class="btn-accent w-full text-base" :disabled="form.processing">
                    {{ form.processing ? 'Signing in…' : 'Sign in' }}
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-ink-soft">
                New here?
                <Link href="/register" class="font-semibold text-accent hover:underline">Start your list</Link>
            </p>
        </div>
    </GuestLayout>
</template>
