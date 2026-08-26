<script setup>
import { router } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import TopBar from '../../Components/TopBar.vue';
import ItemForm from '../../Components/ItemForm.vue';
import AppIcon from '../../Components/AppIcon.vue';

const props = defineProps({
    item: { type: Object, required: true },
});

const item = computed(() => props.item?.data ?? props.item);

const destroy = () => {
    if (confirm('Remove this dream from your list? Its memory and photos are deleted too.')) {
        router.delete(`/items/${item.value.id}`);
    }
};
</script>

<template>
    <AppLayout title="Edit dream" context="meadow">
        <template #top>
            <TopBar title="Edit dream" :back="`/items/${item.id}`" :show-avatar="false" />
        </template>

        <div class="rise-in space-y-8 pb-4">
            <ItemForm :item="item" submit-label="Save changes" />

            <button
                type="button"
                class="mx-auto flex items-center gap-2 text-sm font-semibold text-ink-faint transition hover:text-[#c0392b]"
                @click="destroy"
            >
                <AppIcon name="trash" :size="16" />
                Remove from my list
            </button>
        </div>
    </AppLayout>
</template>
