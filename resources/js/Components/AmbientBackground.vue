<script setup>
// The signature backdrop: a warm gradient wash with slowly drifting
// color blobs and a film-grain overlay, all driven by theme tokens.
</script>

<template>
    <div class="grain fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
        <div
            class="absolute inset-0"
            style="background: linear-gradient(160deg, var(--bg-a) 0%, var(--bg-b) 55%, var(--bg-c) 100%)"
        />
        <div
            class="absolute -top-[12%] -left-[18%] h-[55vh] w-[70vw] rounded-full opacity-60 blur-3xl"
            style="background: radial-gradient(circle, var(--blob-a) 0%, transparent 68%); animation: drift 26s ease-in-out infinite alternate"
        />
        <div
            class="absolute top-[28%] -right-[22%] h-[50vh] w-[65vw] rounded-full opacity-55 blur-3xl"
            style="background: radial-gradient(circle, var(--blob-b) 0%, transparent 68%); animation: drift 32s ease-in-out infinite alternate-reverse"
        />
        <div
            class="absolute -bottom-[15%] left-[8%] h-[45vh] w-[60vw] rounded-full opacity-50 blur-3xl"
            style="background: radial-gradient(circle, var(--blob-c) 0%, transparent 68%); animation: drift 38s ease-in-out infinite alternate"
        />
        <div
            class="absolute top-[8%] right-[18%] h-[30vh] w-[35vw] rounded-full opacity-40 blur-3xl"
            style="background: radial-gradient(circle, var(--blob-d) 0%, transparent 70%); animation: drift 30s ease-in-out infinite alternate-reverse"
        />
    </div>
</template>
