<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
    submitText: {
        type: String,
        default: 'Submit',
    },
    cancelRoute: {
        type: String,
        default: null,
    },
    loading: {
        type: Boolean,
        default: false,
    },
})
</script>

<template>
    <div class="flex gap-2 mt-4">
        <!-- Submit Button -->
        <button
            type="submit"
            :disabled="loading"
            class="rounded bg-blue-500 px-6 py-2 text-white transition hover:bg-blue-600 disabled:cursor-not-allowed disabled:opacity-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2"
        >
            {{ loading ? 'Please wait...' : submitText }}
        </button>

        <!-- Cancel Button -->
        <Link
            v-if="cancelRoute"
            :href="cancelRoute"
            class="rounded bg-gray-500 px-6 py-2 text-white transition hover:bg-gray-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gray-500 focus-visible:ring-offset-2"
        >
            Cancel
        </Link>
    </div>
</template>