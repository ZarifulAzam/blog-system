<script setup>
import Navbar from '@/components/Navbar.vue'
import FlashMessage from '@/components/FlashMessage.vue'
</script>

<template>
    <div>
        <Navbar />
        <FlashMessage />
        <main>
            <slot />
        </main>
    </div>
</template>