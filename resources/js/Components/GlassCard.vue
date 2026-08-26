<script setup>
defineProps({
    strong: { type: Boolean, default: false },
    padded: { type: Boolean, default: true },
});
</script>

<template>
    <div :class="[strong ? 'glass-strong' : 'glass', padded ? 'p-5' : '', 'rounded-3xl']">
        <slot />
    </div>
</template>
