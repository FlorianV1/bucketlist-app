<script setup>
import { router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import TopBar from '../../Components/TopBar.vue';
import AppIcon from '../../Components/AppIcon.vue';
import AvatarBubble from '../../Components/AvatarBubble.vue';
import FormField from '../../Components/FormField.vue';
import ThemePicker from '../../Components/ThemePicker.vue';

defineProps({
    email: { type: String, required: true },
});

const page = usePage();
const user = computed(() => page.props.auth.user);

const form = useForm({
    name: user.value.name,
    username: user.value.username,
    bio: user.value.bio ?? '',
    is_public: user.value.is_public,
    avatar: null,
});

const avatarPreview = ref(user.value.avatar_url);
const avatarInput = ref(null);

const pickAvatar = (event) => {
    const file = event.target.files?.[0];

    if (!file) return;

    form.avatar = file;
    avatarPreview.value = URL.createObjectURL(file);
};

const saveProfile = () => {
    form.transform((data) => ({ ...data, _method: 'patch' }))
        .post('/settings', { forceFormData: true, preserveScroll: true });
};

// Theme switches apply instantly.
const theme = ref(user.value.theme);

watch(theme, (value) => {
    router.patch('/settings/theme', { theme: value }, { preserveScroll: true });
});

const publicUrl = computed(() => `${window.location.origin}/@${user.value.username}`);
const copied = ref(false);

const copyLink = async () => {
    await navigator.clipboard.writeText(publicUrl.value);
    copied.value = true;
    setTimeout(() => (copied.value = false), 2000);
};

const logout = () => router.post('/logout');
</script>

<template>
    <AppLayout title="Settings" context="golden">
        <template #top>
            <TopBar title="Settings" back="/dashboard" :show-avatar="false" />
        </template>

        <div class="space-y-6 pb-4">
            <section class="glass rise-in rounded-[2rem] p-6">
                <h2 class="font-display mb-4 text-lg font-semibold text-ink">Profile</h2>

                <form class="space-y-4" @submit.prevent="saveProfile">
                    <div class="flex items-center gap-4">
                        <button type="button" class="relative" @click="avatarInput.click()" aria-label="Change avatar">
                            <AvatarBubble :name="form.name || 'You'" :url="avatarPreview" :size="72" />
                            <span
                                class="glass-strong absolute -right-1 -bottom-1 flex h-7 w-7 items-center justify-center rounded-full text-ink"
                            >
                                <AppIcon name="camera" :size="14" />
                            </span>
                        </button>
                        <input ref="avatarInput" type="file" accept="image/*" class="hidden" @change="pickAvatar" />
                        <div class="min-w-0 flex-1 text-sm text-ink-soft">
                            <p class="truncate font-semibold text-ink">{{ email }}</p>
                            <p class="mt-0.5 text-xs">Tap the photo to change it</p>
                        </div>
                    </div>
                    <p v-if="form.errors.avatar" class="px-1 text-xs" style="color: #c0392b">{{ form.errors.avatar }}</p>

                    <FormField label="Name" :error="form.errors.name">
                        <input v-model="form.name" type="text" required class="input-glass" />
                    </FormField>

                    <FormField label="Username" :error="form.errors.username">
                        <div class="relative">
                            <span class="absolute top-1/2 left-4 -translate-y-1/2 font-semibold text-ink-faint">@</span>
                            <input v-model="form.username" type="text" required class="input-glass pl-9" />
                        </div>
                    </FormField>

                    <FormField label="Bio" :error="form.errors.bio" optional>
                        <input v-model="form.bio" type="text" maxlength="160" class="input-glass" placeholder="One line about your dreams" />
                    </FormField>

                    <button type="submit" class="btn-accent w-full" :disabled="form.processing">
                        {{ form.processing ? 'Saving…' : 'Save profile' }}
                    </button>
                </form>
            </section>

            <section class="glass rise-in rounded-[2rem] p-6" style="animation-delay: 0.08s">
                <h2 class="font-display mb-1 text-lg font-semibold text-ink">Public page</h2>
                <p class="text-sm text-ink-soft">
                    Your shared dreams live on a beautiful page anyone can visit.
                </p>

                <label class="mt-4 flex cursor-pointer items-center justify-between gap-3">
                    <span class="flex items-center gap-2.5 text-sm font-semibold text-ink">
                        <AppIcon name="globe" :size="18" class="text-accent" />
                        Page is {{ form.is_public ? 'live' : 'off' }}
                    </span>
                    <button
                        type="button"
                        role="switch"
                        :aria-checked="form.is_public"
                        class="relative h-7 w-12 rounded-full transition-colors duration-300"
                        :style="form.is_public ? 'background: linear-gradient(135deg, var(--accent), var(--accent-soft))' : 'background: var(--line)'"
                        @click="form.is_public = !form.is_public; saveProfile()"
                    >
                        <span
                            class="absolute top-1 h-5 w-5 rounded-full bg-white shadow transition-all duration-300"
                            :style="form.is_public ? 'left: calc(100% - 1.5rem)' : 'left: 0.25rem'"
                        />
                    </button>
                </label>

                <div v-if="form.is_public" class="mt-4 flex items-center gap-2">
                    <p class="input-glass flex-1 truncate !py-2.5 text-sm text-ink-soft">{{ publicUrl }}</p>
                    <button type="button" class="btn-ghost !px-3.5 !py-2.5" @click="copyLink" aria-label="Copy link">
                        <AppIcon :name="copied ? 'check' : 'link'" :size="17" />
                    </button>
                    <a :href="`/@${user.username}`" target="_blank" class="btn-ghost !px-3.5 !py-2.5" aria-label="Open page">
                        <AppIcon name="arrow-right" :size="17" />
                    </a>
                </div>
            </section>

            <section class="glass rise-in rounded-[2rem] p-6" style="animation-delay: 0.16s">
                <h2 class="font-display mb-1 text-lg font-semibold text-ink">Your vibe</h2>
                <p class="mb-4 text-sm text-ink-soft">The whole app dresses to match.</p>
                <ThemePicker v-model="theme" />
            </section>

            <button
                type="button"
                class="rise-in mx-auto flex items-center gap-2 text-sm font-semibold text-ink-faint transition hover:text-ink"
                style="animation-delay: 0.22s"
                @click="logout"
            >
                <AppIcon name="logout" :size="16" />
                Sign out
            </button>
        </div>
    </AppLayout>
</template>
