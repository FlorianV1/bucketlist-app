<script setup>
import { router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import TopBar from '../../Components/TopBar.vue';
import AppIcon from '../../Components/AppIcon.vue';
import StatusPill from '../../Components/StatusPill.vue';
import CategoryChip from '../../Components/CategoryChip.vue';
import BudgetBar from '../../Components/BudgetBar.vue';
import PhotoStrip from '../../Components/PhotoStrip.vue';
import { categoryMeta, countdownLabel, formatDate, gradientStyle } from '../../lib/utils';

const props = defineProps({
    item: { type: Object, required: true },
    isOwner: { type: Boolean, required: true },
});

const item = computed(() => props.item?.data ?? props.item);
const countdown = computed(() => (item.value.status === 'planned' ? countdownLabel(item.value.days_until) : null));

const milestonesDone = computed(() => (item.value.milestones ?? []).filter((m) => m.is_done).length);

const toggleMilestone = (milestone) => {
    router.patch(`/milestones/${milestone.id}`, { is_done: !milestone.is_done }, { preserveScroll: true });
};

const newMilestone = ref('');

const addMilestone = () => {
    if (!newMilestone.value.trim()) return;

    router.post(
        `/items/${item.value.id}/milestones`,
        { title: newMilestone.value.trim() },
        { preserveScroll: true, onSuccess: () => (newMilestone.value = '') },
    );
};

const removeMilestone = (milestone) => {
    router.delete(`/milestones/${milestone.id}`, { preserveScroll: true });
};

const savedInput = ref(null);
const editingBudget = ref(false);
const budgetDraft = ref('');

const startBudgetEdit = () => {
    budgetDraft.value = item.value.budget_saved ?? 0;
    editingBudget.value = true;
    requestAnimationFrame(() => savedInput.value?.focus());
};

const saveBudget = () => {
    router.patch(
        `/items/${item.value.id}/budget`,
        { budget_saved: budgetDraft.value || 0 },
        { preserveScroll: true, onSuccess: () => (editingBudget.value = false) },
    );
};

const capsuleRevealed = ref(false);

const showComplete = ref(false);
const completeForm = useForm({
    completed_on: new Date().toISOString().slice(0, 10),
    story: '',
    photos: [],
});
const photoPreviews = ref([]);
const photosInput = ref(null);

const pickPhotos = (event) => {
    const files = Array.from(event.target.files ?? []).slice(0, 6);
    completeForm.photos = files;
    photoPreviews.value = files.map((file) => URL.createObjectURL(file));
};

const submitComplete = () => {
    completeForm.post(`/items/${item.value.id}/complete`, {
        forceFormData: true,
        onSuccess: () => (showComplete.value = false),
    });
};

const revertCompletion = () => {
    if (confirm('Move this back to “planned”? The memory and its photos will be removed.')) {
        router.delete(`/items/${item.value.id}/complete`, { preserveScroll: true });
    }
};
</script>

<template>
    <AppLayout :title="item.title" context="meadow">
        <template #top>
            <TopBar :back="isOwner ? '/items' : '/friends'" :show-avatar="false">
                <template #title><span /></template>
                <template #actions>
                    <a
                        v-if="isOwner"
                        :href="`/items/${item.id}/edit`"
                        class="glass flex h-10 w-10 items-center justify-center rounded-full text-ink-soft transition hover:text-ink"
                        aria-label="Edit"
                        @click.prevent="router.visit(`/items/${item.id}/edit`)"
                    >
                        <AppIcon name="pencil" :size="18" />
                    </a>
                </template>
            </TopBar>
        </template>

        <div class="space-y-4 pb-6">
            <div class="rise-in relative overflow-hidden rounded-[2rem] shadow-lg">
                <div class="relative h-56" :style="item.cover_url ? '' : gradientStyle(item.category)">
                    <img v-if="item.cover_url" :src="item.cover_url" :alt="item.title" class="h-full w-full object-cover" />
                    <span v-else class="absolute inset-0 flex items-center justify-center text-6xl opacity-90">
                        {{ categoryMeta(item.category).emoji }}
                    </span>
                    <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(30,18,8,0.05) 30%, rgba(30,18,8,0.6) 100%)" />
                    <div class="absolute top-4 left-4 flex gap-2">
                        <StatusPill :status="item.status" />
                    </div>
                    <div class="absolute right-5 bottom-4 left-5">
                        <p class="font-display text-[1.75rem] leading-tight font-semibold text-white">{{ item.title }}</p>
                    </div>
                </div>
            </div>

            <div class="rise-in flex flex-wrap items-center gap-2" style="animation-delay: 0.08s">
                <CategoryChip :category="item.category" />
                <span v-if="item.location" class="inline-flex items-center gap-1 rounded-full border border-line bg-surface px-2.5 py-1 text-xs font-semibold text-ink-soft">
                    <AppIcon name="map-pin" :size="12" />
                    {{ item.location }}
                </span>
                <span v-if="item.target_date && item.status !== 'completed'" class="inline-flex items-center gap-1 rounded-full border border-line bg-surface px-2.5 py-1 text-xs font-semibold text-ink-soft">
                    <AppIcon name="calendar" :size="12" />
                    {{ formatDate(item.target_date) }}
                </span>
                <span v-if="isOwner && item.visibility === 'public'" class="inline-flex items-center gap-1 rounded-full bg-accent/10 px-2.5 py-1 text-xs font-semibold text-accent">
                    <AppIcon name="globe" :size="12" />
                    Shared
                </span>
            </div>

            <div v-if="countdown" class="glass rise-in flex items-center gap-4 rounded-3xl p-5" style="animation-delay: 0.12s">
                <span class="flex h-12 w-12 items-center justify-center rounded-full text-accent" style="background: color-mix(in srgb, var(--accent) 12%, transparent)">
                    <AppIcon name="calendar" :size="22" />
                </span>
                <div>
                    <p class="font-display text-xl font-semibold text-ink">{{ countdown }}</p>
                    <p class="text-xs text-ink-soft">until this dream has its day</p>
                </div>
            </div>

            <div v-if="item.description" class="glass rise-in rounded-3xl p-5" style="animation-delay: 0.16s">
                <p class="text-[15px] leading-relaxed whitespace-pre-line text-ink">{{ item.description }}</p>
            </div>

            <div v-if="item.budget_target" class="glass rise-in rounded-3xl p-5" style="animation-delay: 0.2s">
                <div class="mb-3 flex items-center justify-between">
                    <p class="flex items-center gap-2 text-sm font-bold text-ink">
                        <AppIcon name="wallet" :size="16" class="text-accent" />
                        Dream fund
                    </p>
                    <button
                        v-if="isOwner && !editingBudget"
                        type="button"
                        class="text-xs font-semibold text-accent"
                        @click="startBudgetEdit"
                    >
                        Update savings
                    </button>
                </div>
                <BudgetBar :saved="item.budget_saved" :target="item.budget_target" />
                <form v-if="editingBudget" class="mt-3 flex gap-2" @submit.prevent="saveBudget">
                    <input
                        ref="savedInput"
                        v-model="budgetDraft"
                        type="number"
                        min="0"
                        step="1"
                        class="input-glass !py-2.5"
                        placeholder="Saved so far (€)"
                    />
                    <button type="submit" class="btn-accent !px-4 !py-2.5 text-sm">Save</button>
                </form>
            </div>

            <div v-if="isOwner || (item.milestones ?? []).length" class="glass rise-in rounded-3xl p-5" style="animation-delay: 0.24s">
                <div class="mb-3 flex items-center justify-between">
                    <p class="flex items-center gap-2 text-sm font-bold text-ink">
                        <AppIcon name="flag" :size="16" class="text-accent" />
                        Milestones
                    </p>
                    <p v-if="(item.milestones ?? []).length" class="text-xs font-semibold text-ink-faint">
                        {{ milestonesDone }}/{{ item.milestones.length }}
                    </p>
                </div>

                <ul v-if="(item.milestones ?? []).length" class="space-y-1.5">
                    <li v-for="milestone in item.milestones" :key="milestone.id" class="group flex items-center gap-3">
                        <button
                            type="button"
                            class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border transition-all active:scale-90"
                            :class="milestone.is_done ? 'border-transparent text-on-accent' : ''"
                            :style="milestone.is_done ? 'background: linear-gradient(135deg, var(--accent), var(--accent-soft))' : 'border-color: var(--line)'"
                            :disabled="!isOwner"
                            @click="toggleMilestone(milestone)"
                        >
                            <AppIcon v-if="milestone.is_done" name="check" :size="13" />
                        </button>
                        <span class="flex-1 text-sm" :class="milestone.is_done ? 'text-ink-faint line-through' : 'text-ink'">
                            {{ milestone.title }}
                        </span>
                        <button
                            v-if="isOwner"
                            type="button"
                            class="text-ink-faint opacity-0 transition group-hover:opacity-100 focus:opacity-100"
                            aria-label="Remove milestone"
                            @click="removeMilestone(milestone)"
                        >
                            <AppIcon name="x" :size="14" />
                        </button>
                    </li>
                </ul>

                <form v-if="isOwner && item.status !== 'completed'" class="mt-3 flex gap-2" @submit.prevent="addMilestone">
                    <input
                        v-model="newMilestone"
                        type="text"
                        maxlength="120"
                        class="input-glass !py-2.5 text-sm"
                        placeholder="Add a step, e.g. Book the flights"
                    />
                    <button type="submit" class="btn-ghost !px-3.5 !py-2.5" aria-label="Add milestone">
                        <AppIcon name="plus" :size="18" />
                    </button>
                </form>
            </div>

            <div
                v-if="isOwner && item.note_to_self && item.status !== 'completed'"
                class="glass rise-in rounded-3xl p-5"
                style="animation-delay: 0.28s"
            >
                <div class="flex items-center justify-between">
                    <p class="flex items-center gap-2 text-sm font-bold text-ink">
                        <AppIcon name="lock" :size="15" class="text-accent" />
                        Time capsule
                    </p>
                    <button type="button" class="text-xs font-semibold text-accent" @click="capsuleRevealed = !capsuleRevealed">
                        {{ capsuleRevealed ? 'Seal it again' : 'Peek anyway' }}
                    </button>
                </div>
                <p
                    class="font-display mt-3 text-[15px] leading-relaxed text-ink italic transition-all duration-500"
                    :class="capsuleRevealed ? '' : 'blur-sm select-none'"
                >
                    “{{ item.note_to_self }}”
                </p>
                <p class="mt-2 text-xs text-ink-faint">Revealed with fanfare the day you complete this dream.</p>
            </div>

            <div v-if="item.status === 'completed' && item.memory" class="rise-in space-y-3" style="animation-delay: 0.28s">
                <div class="glass-strong rounded-3xl p-5">
                    <p class="text-xs font-bold tracking-[0.2em] text-accent uppercase">The memory</p>
                    <p class="font-display mt-1 text-lg font-semibold text-ink">{{ formatDate(item.memory.completed_on) }}</p>
                    <p v-if="item.memory.story" class="mt-3 text-[15px] leading-relaxed whitespace-pre-line text-ink">
                        {{ item.memory.story }}
                    </p>
                    <PhotoStrip v-if="item.memory.photo_urls.length" :urls="item.memory.photo_urls" class="mt-4" />
                </div>
                <button
                    v-if="isOwner"
                    type="button"
                    class="mx-auto flex items-center gap-1.5 text-xs font-semibold text-ink-faint transition hover:text-ink-soft"
                    @click="revertCompletion"
                >
                    <AppIcon name="refresh" :size="13" />
                    Not done after all
                </button>
            </div>

            <button
                v-if="isOwner && item.status !== 'completed'"
                type="button"
                class="btn-accent rise-in w-full text-base"
                style="animation-delay: 0.32s"
                @click="showComplete = true"
            >
                I did it! ✨
            </button>
        </div>

        <Teleport to="body">
            <div v-if="showComplete" class="fixed inset-0 z-50 flex items-end justify-center sm:items-center">
                <div class="absolute inset-0 bg-black/30 backdrop-blur-sm" @click="showComplete = false" />
                <div class="glass-strong pop-in relative max-h-[90vh] w-full max-w-md overflow-y-auto rounded-t-[2rem] p-6 sm:rounded-[2rem]">
                    <p class="font-display text-2xl font-semibold text-ink">You did it! 🎉</p>
                    <p class="mt-1 text-sm text-ink-soft">Save the memory while it’s still warm.</p>

                    <form class="mt-5 space-y-4" @submit.prevent="submitComplete">
                        <div>
                            <p class="mb-1.5 px-1 text-sm font-semibold text-ink">When?</p>
                            <input v-model="completeForm.completed_on" type="date" required class="input-glass" :max="new Date().toISOString().slice(0, 10)" />
                            <p v-if="completeForm.errors.completed_on" class="mt-1 px-1 text-xs" style="color: #c0392b">{{ completeForm.errors.completed_on }}</p>
                        </div>

                        <div>
                            <p class="mb-1.5 px-1 text-sm font-semibold text-ink">How was it? <span class="font-normal text-ink-faint">(optional)</span></p>
                            <textarea
                                v-model="completeForm.story"
                                rows="4"
                                maxlength="4000"
                                class="input-glass resize-none"
                                placeholder="The story you’ll want to reread in ten years…"
                            />
                        </div>

                        <div>
                            <p class="mb-1.5 px-1 text-sm font-semibold text-ink">Photos <span class="font-normal text-ink-faint">(up to 6)</span></p>
                            <div class="flex flex-wrap gap-2">
                                <img
                                    v-for="(preview, index) in photoPreviews"
                                    :key="index"
                                    :src="preview"
                                    alt=""
                                    class="h-16 w-16 rounded-xl object-cover"
                                />
                                <button
                                    type="button"
                                    class="glass flex h-16 w-16 items-center justify-center rounded-xl text-ink-faint"
                                    @click="photosInput.click()"
                                >
                                    <AppIcon name="camera" :size="22" />
                                </button>
                            </div>
                            <input ref="photosInput" type="file" accept="image/*" multiple class="hidden" @change="pickPhotos" />
                            <p v-if="completeForm.errors.photos" class="mt-1 px-1 text-xs" style="color: #c0392b">{{ completeForm.errors.photos }}</p>
                        </div>

                        <div class="flex gap-2.5 pt-1">
                            <button type="button" class="btn-ghost flex-1" @click="showComplete = false">Not yet</button>
                            <button type="submit" class="btn-accent flex-1" :disabled="completeForm.processing">
                                {{ completeForm.processing ? 'Saving…' : 'Complete it' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>
    </AppLayout>
</template>
