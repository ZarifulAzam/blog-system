<script setup>
const model = defineModel()

defineProps({
    categories: {
        type:    Array,
        default: () => [],
    },
    error: {
        type:    String,
        default: null,
    },
    label: {
        type:    String,
        default: 'Category',
    },
    placeholder: {
        type:    String,
        default: '-- Select Category --',
    },
})
</script>

<template>
    <div class="mb-4">

        <label class="block text-sm font-medium text-gray-700 mb-1">
            {{ label }}
        </label>

        <select
            v-model="model"
            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
            :class="error ? 'border-red-400' : 'border-gray-300'"
        >
            <option :value="null">{{ placeholder }}</option>
            <option
                v-for="category in categories"
                :key="category.id"
                :value="category.id"
            >
                {{ category.name }}
            </option>
        </select>

        <p v-if="error" class="text-red-500 text-sm mt-1">
            {{ error }}
        </p>

    </div>
</template>