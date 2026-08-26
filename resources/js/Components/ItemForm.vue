<script setup>
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AppIcon from './AppIcon.vue';
import CategoryPicker from './CategoryPicker.vue';
import FormField from './FormField.vue';

const props = defineProps({
    item: { type: Object, default: null },
    submitLabel: { type: String, default: 'Save dream' },
});

const form = useForm({
    title: props.item?.title ?? '',
    description: props.item?.description ?? '',
    category: props.item?.category ?? 'travel',
    status: props.item?.status && props.item.status !== 'completed' ? props.item.status : 'dreaming',
    visibility: props.item?.visibility ?? 'private',
    location: props.item?.location ?? '',
    target_date: props.item?.target_date ?? '',
    budget_target: props.item?.budget_target ?? '',
    budget_saved: props.item?.budget_saved ?? '',
    note_to_self: props.item?.note_to_self ?? '',
    cover: null,
});

const coverPreview = ref(props.item?.cover_url ?? null);
const coverInput = ref(null);

const pickCover = (event) => {
    const file = event.target.files?.[0];

    if (!file) return;

    form.cover = file;
    coverPreview.value = URL.createObjectURL(file);
};

const submit = () => {
    const options = { forceFormData: true, preserveScroll: true };

    // Normalize empty strings so "cleared" fields validate as null.
    form.transform((data) => ({
        ...data,
        description: data.description || '',
        location: data.location || '',
        target_date: data.status === 'planned' ? data.target_date || '' : data.target_date || '',
        budget_target: data.budget_target === '' ? '' : data.budget_target,
        budget_saved: data.budget_saved === '' ? '' : data.budget_saved,
        ...(props.item ? { _method: 'put' } : {}),
    }));

    if (props.item) {
        form.post(`/items/${props.item.id}`, options);
    } else {
        form.post('/items', options);
    }
};
</script>

<template>
    <form class="space-y-5" @submit.prevent="submit">
        <FormField label="What do you dream of?" :error="form.errors.title">
            <input
                v-model="form.title"
                type="text"
                required
                maxlength="120"
                class="input-glass font-display !text-lg"
                placeholder="Ride a hot air balloon over Cappadocia"
            />
        </FormField>

        <div>
            <p class="mb-2 px-1 text-sm font-semibold text-ink">Category</p>
            <CategoryPicker v-model="form.category" />
            <p v-if="form.errors.category" class="mt-1.5 px-1 text-xs font-medium" style="color: #c0392b">
                {{ form.errors.category }}
            </p>
        </div>

        <div>
            <p class="mb-2 px-1 text-sm font-semibold text-ink">Where is it at?</p>
            <div class="glass grid grid-cols-2 gap-1 rounded-full p-1">
                <button
                    v-for="option in [
                        { value: 'dreaming', label: '💭 Still dreaming' },
                        { value: 'planned', label: '📅 Planned' },
                    ]"
                    :key="option.value"
                    type="button"
                    class="rounded-full py-2.5 text-sm font-semibold transition-all"
                    :class="form.status === option.value ? 'text-on-accent shadow-md' : 'text-ink-soft'"
                    :style="form.status === option.value ? 'background: linear-gradient(135deg, var(--accent), var(--accent-soft))' : ''"
                    @click="form.status = option.value"
                >
                    {{ option.label }}
                </button>
            </div>
        </div>

        <FormField v-if="form.status === 'planned'" label="Target date" :error="form.errors.target_date" optional>
            <input v-model="form.target_date" type="date" class="input-glass" />
        </FormField>

        <FormField label="The story behind it" :error="form.errors.description" optional>
            <textarea
                v-model="form.description"
                rows="3"
                maxlength="2000"
                class="input-glass resize-none"
                placeholder="Why this dream? What would it feel like?"
            />
        </FormField>

        <FormField label="Location" :error="form.errors.location" optional>
            <input v-model="form.location" type="text" maxlength="120" class="input-glass" placeholder="Göreme, Türkiye" />
        </FormField>

        <div class="grid grid-cols-2 gap-3">
            <FormField label="Budget goal (€)" :error="form.errors.budget_target" optional>
                <input v-model="form.budget_target" type="number" min="0" step="1" class="input-glass" placeholder="2000" />
            </FormField>
            <FormField label="Saved so far (€)" :error="form.errors.budget_saved" optional>
                <input v-model="form.budget_saved" type="number" min="0" step="1" class="input-glass" placeholder="0" />
            </FormField>
        </div>

        <div>
            <p class="mb-2 px-1 text-sm font-semibold text-ink">Cover photo</p>
            <button
                type="button"
                class="relative block w-full overflow-hidden rounded-3xl border border-dashed transition hover:opacity-90"
                style="border-color: var(--line)"
                @click="coverInput.click()"
            >
                <img v-if="coverPreview" :src="coverPreview" alt="" class="h-44 w-full object-cover" />
                <span v-else class="glass flex h-32 w-full flex-col items-center justify-center gap-2 text-ink-faint">
                    <AppIcon name="camera" :size="26" />
                    <span class="text-sm font-medium">Add a photo of the dream</span>
                </span>
                <span
                    v-if="coverPreview"
                    class="glass-strong absolute right-3 bottom-3 inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold text-ink"
                >
                    <AppIcon name="camera" :size="14" />
                    Change
                </span>
            </button>
            <input ref="coverInput" type="file" accept="image/*" class="hidden" @change="pickCover" />
            <p v-if="form.errors.cover" class="mt-1.5 px-1 text-xs font-medium" style="color: #c0392b">{{ form.errors.cover }}</p>
        </div>

        <FormField
            label="Time capsule ✨"
            :error="form.errors.note_to_self"
            hint="A note to future you — sealed until the day you complete this dream."
            optional
        >
            <textarea
                v-model="form.note_to_self"
                rows="2"
                maxlength="1000"
                class="input-glass resize-none"
                placeholder="Dear future me…"
            />
        </FormField>

        <div>
            <p class="mb-2 px-1 text-sm font-semibold text-ink">Who can see it?</p>
            <div class="glass grid grid-cols-2 gap-1 rounded-full p-1">
                <button
                    v-for="option in [
                        { value: 'private', label: 'Private', icon: 'lock' },
                        { value: 'public', label: 'Shared', icon: 'globe' },
                    ]"
                    :key="option.value"
                    type="button"
                    class="flex items-center justify-center gap-1.5 rounded-full py-2.5 text-sm font-semibold transition-all"
                    :class="form.visibility === option.value ? 'text-on-accent shadow-md' : 'text-ink-soft'"
                    :style="form.visibility === option.value ? 'background: linear-gradient(135deg, var(--accent), var(--accent-soft))' : ''"
                    @click="form.visibility = option.value"
                >
                    <AppIcon :name="option.icon" :size="15" />
                    {{ option.label }}
                </button>
            </div>
            <p class="mt-1.5 px-1 text-xs text-ink-faint">
                Shared dreams appear to friends and on your public page.
            </p>
        </div>

        <button type="submit" class="btn-accent w-full text-base" :disabled="form.processing">
            {{ form.processing ? 'Saving…' : submitLabel }}
        </button>
    </form>
</template>
