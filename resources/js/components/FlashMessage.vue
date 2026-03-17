<script setup>
import { usePage } from '@inertiajs/vue3'
import { computed, ref, watch } from 'vue'
import {
    CheckCircleIcon,
    XCircleIcon,
    XMarkIcon,
} from '@heroicons/vue/24/outline'

const page = usePage()

const show    = ref(false)
const type    = ref('success') // success or error

// ✅ Watch both success and error flash
const successMessage = computed(() => page.props.flash?.success)
const errorMessage   = computed(() => page.props.flash?.error)

const message = computed(() => successMessage.value || errorMessage.value)

watch([successMessage, errorMessage], ([success, error]) => {
    if (success || error) {
        // ✅ Set type based on which message exists
        type.value = success ? 'success' : 'error'
        show.value = true

        // ✅ Auto hide after 3 seconds
        setTimeout(() => {
            show.value = false
        }, 3000)
    }
}, { immediate: true })
</script>

<template>
    <!-- ✅ Transition for smooth fade + slide -->
    <Transition
        enter-active-class="transition duration-300 ease-out"
        enter-from-class="opacity-0 translate-y-2"
        enter-to-class="opacity-100 translate-y-0"
        leave-active-class="transition duration-200 ease-in"
        leave-from-class="opacity-100 translate-y-0"
        leave-to-class="opacity-0 translate-y-2"
    >
        <div
            v-if="show && message"
            :class="[
                'fixed top-6 right-6 z-50 flex items-center gap-3 px-5 py-3 rounded-xl shadow-lg text-white',
                type === 'success' ? 'bg-green-500' : 'bg-red-500'
            ]"
        >
            <!-- ✅ Icon based on type -->
            <CheckCircleIcon v-if="type === 'success'" class="w-5 h-5 shrink-0" />
            <XCircleIcon     v-else                    class="w-5 h-5 shrink-0" />

            <span class="text-sm font-medium">{{ message }}</span>

            <!-- Close Button -->
            <button
                @click="show = false"
                class="ml-2 hover:opacity-70 transition"
            >
                <XMarkIcon class="w-4 h-4" />
            </button>

        </div>
    </Transition>
</template>