<script setup>
import { ref } from 'vue';

defineProps({
    urls: { type: Array, required: true },
});

const openUrl = ref(null);
</script>

<template>
    <div>
        <div class="grid grid-cols-3 gap-2">
            <button
                v-for="(url, index) in urls"
                :key="index"
                type="button"
                class="block overflow-hidden rounded-2xl transition hover:opacity-90 active:scale-95"
                @click="openUrl = url"
            >
                <img :src="url" alt="" class="aspect-square w-full object-cover" />
            </button>
        </div>

        <Teleport to="body">
            <div
                v-if="openUrl"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
                @click="openUrl = null"
            >
                <img :src="openUrl" alt="" class="pop-in max-h-full max-w-full rounded-3xl object-contain" />
            </div>
        </Teleport>
    </div>
</template>
