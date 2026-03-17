<script setup>
import { computed, useAttrs } from 'vue'

defineOptions({ inheritAttrs: false })

const props = defineProps({
    label: String,
    type: {
        type: String,
        default: 'text',
    },
    id: {
        type: String,
        default: null,
    },
    modelValue: String,
    placeholder: String,
    error: String,
})

defineEmits(['update:modelValue'])

const attrs = useAttrs()

const inputId = computed(() => {
    if (props.id) {
        return props.id
    }

    if (typeof attrs.id === 'string' && attrs.id.length > 0) {
        return attrs.id
    }

    return `input-${(props.label ?? 'field').toLowerCase().replace(/\s+/g, '-')}`
})

const errorId = computed(() => `${inputId.value}-error`)
</script>

<template>
    <div class="mb-4">
        <!-- Label -->
        <label :for="inputId" class="mb-2 block text-sm font-semibold text-gray-700">
            {{ label }}
        </label>

        <!-- Textarea -->
        <textarea
            v-if="type === 'textarea'"
            v-bind="$attrs"
            :id="inputId"
            :value="modelValue"
            :placeholder="placeholder"
            :aria-invalid="Boolean(error)"
            :aria-describedby="error ? errorId : undefined"
            @input="$emit('update:modelValue', $event.target.value)"
            class="w-full rounded border px-3 py-2 text-sm text-gray-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-1"
            :class="error ? 'border-red-400 focus-visible:ring-red-500' : 'border-gray-300'"
        />

        <!-- All Other Inputs -->
        <input
            v-else
            v-bind="$attrs"
            :id="inputId"
            :type="type"
            :value="modelValue"
            :placeholder="placeholder"
            :aria-invalid="Boolean(error)"
            :aria-describedby="error ? errorId : undefined"
            @input="$emit('update:modelValue', $event.target.value)"
            class="w-full rounded border px-3 py-2 text-sm text-gray-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-1"
            :class="error ? 'border-red-400 focus-visible:ring-red-500' : 'border-gray-300'"
        />

        <!-- Error -->
        <span v-if="error" :id="errorId" class="mt-1 block text-sm text-red-600">
            {{ error }}
        </span>
    </div>
</template>