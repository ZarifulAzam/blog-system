<script setup>
import FlashMessage from '@/components/FlashMessage.vue'
</script>

<template>
    <div class="min-h-screen bg-gray-50">
        <FlashMessage />
        <main>
            <slot />
        </main>
    </div>
</template>