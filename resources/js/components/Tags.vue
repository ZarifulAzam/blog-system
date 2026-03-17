<script setup>
const model = defineModel({
    type:    Array,
    default: () => [],
})

defineProps({
    tags: {
        type:    Array,
        default: () => [],
    },
    error: {
        type:    String,
        default: null,
    },
    label: {
        type:    String,
        default: 'Tags',
    },
})

// ✅ Toggle tag
// If already selected → remove
// If not selected → add
const toggleTag = (tagId) => {
    if (model.value.includes(tagId)) {
        model.value = model.value.filter(id => id !== tagId)
    } else {
        model.value = [...model.value, tagId]
    }
}
</script>

<template>
    <div class="mb-4">

        <label class="block text-sm font-medium text-gray-700 mb-2">
            {{ label }}
        </label>

        <div class="flex flex-wrap gap-2">
            <button
                v-for="tag in tags"
                :key="tag.id"
                type="button"
                @click="toggleTag(tag.id)"
                :class="[
                    'px-3 py-1 rounded-full text-sm border transition',
                    model.includes(tag.id)
                        ? 'bg-blue-500 text-white border-blue-500'
                        : 'bg-white text-gray-600 border-gray-300 hover:border-blue-400'
                ]"
            >
                {{ tag.name }}
            </button>
        </div>

        <!-- ✅ Show how many tags selected -->
        <p v-if="model.length > 0" class="text-xs text-blue-500 mt-2">
            {{ model.length }} {{ model.length === 1 ? 'tag' : 'tags' }} selected
        </p>

        <p v-if="error" class="text-red-500 text-sm mt-1">
            {{ error }}
        </p>

    </div>
</template>