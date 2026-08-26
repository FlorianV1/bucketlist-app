<script setup>
import AppLayout from '../../Layouts/AppLayout.vue';
import TopBar from '../../Components/TopBar.vue';
import ItemForm from '../../Components/ItemForm.vue';
</script>

<template>
    <AppLayout title="New dream" context="meadow">
        <template #top>
            <TopBar title="New dream" back="/items" :show-avatar="false" />
        </template>

        <div class="rise-in pb-4">
            <ItemForm submit-label="Add to my list ✨" />
        </div>
    </AppLayout>
</template>
