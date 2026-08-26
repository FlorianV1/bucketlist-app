<script setup>
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import AppIcon from './AppIcon.vue';

const props = defineProps({
    username: { type: String, required: true },
    isFollowing: { type: Boolean, required: true },
});

const busy = ref(false);

const toggle = () => {
    busy.value = true;

    const options = {
        preserveScroll: true,
        preserveState: false,
        onFinish: () => (busy.value = false),
    };

    if (props.isFollowing) {
        router.delete(`/users/${props.username}/follow`, options);
    } else {
        router.post(`/users/${props.username}/follow`, {}, options);
    }
};
</script>

<template>
    <button
        type="button"
        :disabled="busy"
        class="inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-sm font-semibold transition active:scale-95"
        :class="isFollowing ? 'border border-line bg-surface text-ink-soft' : 'btn-accent !py-2 !px-4 text-sm'"
        @click="toggle"
    >
        <AppIcon :name="isFollowing ? 'check' : 'plus'" :size="15" />
        {{ isFollowing ? 'Following' : 'Follow' }}
    </button>
</template>
