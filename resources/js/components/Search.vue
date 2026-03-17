<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import {
    MagnifyingGlassIcon,
    XMarkIcon,
    FolderIcon,
    TagIcon,
} from '@heroicons/vue/24/outline'

const props = defineProps({
    categories: {
        type:    Array,
        default: () => [],
    },
    tags: {
        type:    Array,
        default: () => [],
    },
    filters: {
        type:    Object,
        default: () => ({}),
    },
})

const emit = defineEmits([
    'filterCategory',
    'filterTag',
    'clearFilters',
    'removeCategory',
    'removeTag',
])

const model        = defineModel({ default: '' })
const dropdownOpen = ref(false)
const searchBarRef = ref(null)

const activeCategoryName = () => {
    if (!props.filters.category) return null
    return props.categories.find(c => c.slug === props.filters.category)?.name
}

const activeTagName = () => {
    if (!props.filters.tag) return null
    return props.tags.find(t => t.slug === props.filters.tag)?.name
}

const hasFilters = () => {
    return props.filters.category || props.filters.tag || model.value
}

const handleClickOutside = (e) => {
    if (searchBarRef.value && !searchBarRef.value.contains(e.target)) {
        dropdownOpen.value = false
    }
}

onMounted(() => document.addEventListener('click', handleClickOutside))
onUnmounted(() => document.removeEventListener('click', handleClickOutside))
</script>

<template>
    <div ref="searchBarRef" class="relative">

        <!-- Search Bar -->
        <div
            @click="dropdownOpen = true"
            :class="[
                'flex items-center flex-wrap gap-2 w-full border-2 rounded-xl px-4 py-2 bg-white cursor-text transition',
                dropdownOpen
                    ? 'border-blue-400 shadow-md'
                    : 'border-gray-200 hover:border-gray-300'
            ]"
        >
            <!-- ✅ Heroicon -->
            <MagnifyingGlassIcon class="w-5 h-5 text-gray-400 shrink-0" />

            <!-- ✅ Active Category Pill -->
            <span
                v-if="filters.category"
                class="flex items-center gap-1 bg-blue-100 text-blue-700 text-sm px-2 py-0.5 rounded-full"
            >
                <FolderIcon class="w-3 h-3" />
                {{ activeCategoryName() }}
                <button
                    @click.stop="emit('removeCategory')"
                    class="hover:text-blue-900 ml-1"
                >
                    <XMarkIcon class="w-3 h-3" />
                </button>
            </span>

            <!-- ✅ Active Tag Pill -->
            <span
                v-if="filters.tag"
                class="flex items-center gap-1 bg-gray-100 text-gray-700 text-sm px-2 py-0.5 rounded-full"
            >
                <TagIcon class="w-3 h-3" />
                #{{ activeTagName() }}
                <button
                    @click.stop="emit('removeTag')"
                    class="hover:text-gray-900 ml-1"
                >
                    <XMarkIcon class="w-3 h-3" />
                </button>
            </span>

            <!-- Text Input -->
            <input
                v-model="model"
                type="text"
                placeholder="Search posts..."
                class="flex-1 outline-none bg-transparent text-sm min-w-30"
            />

            <!-- ✅ Clear All -->
            <button
                v-if="hasFilters()"
                @click.stop="emit('clearFilters')"
                class="shrink-0 text-gray-400 hover:text-red-500 transition"
            >
                <XMarkIcon class="w-4 h-4" />
            </button>

        </div>

        <!-- Dropdown Panel -->
        <div
            v-if="dropdownOpen"
            class="absolute top-full left-0 right-0 mt-2 bg-white border border-gray-200 rounded-xl shadow-lg z-50 p-4"
        >

            <!-- Categories -->
            <div class="mb-4">
                <p class="flex items-center gap-1 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">
                    <FolderIcon class="w-3 h-3" />
                    Categories
                </p>
                <div class="flex flex-wrap gap-2">
                    <button
                        v-for="category in categories"
                        :key="category.id"
                        @click="emit('filterCategory', category.slug)"
                        :class="[
                            'px-3 py-1 rounded-full text-sm border transition',
                            filters.category === category.slug
                                ? 'bg-blue-500 text-white border-blue-500'
                                : 'bg-white text-gray-600 border-gray-200 hover:border-blue-400 hover:text-blue-500'
                        ]"
                    >
                        {{ category.name }}
                    </button>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-gray-100 mb-4" />

            <!-- Tags -->
            <div>
                <p class="flex items-center gap-1 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">
                    <TagIcon class="w-3 h-3" />
                    Tags
                </p>
                <div class="flex flex-wrap gap-2">
                    <button
                        v-for="tag in tags"
                        :key="tag.id"
                        @click="emit('filterTag', tag.slug)"
                        :class="[
                            'px-3 py-1 rounded-full text-sm border transition',
                            filters.tag === tag.slug
                                ? 'bg-gray-700 text-white border-gray-700'
                                : 'bg-white text-gray-600 border-gray-200 hover:border-gray-500 hover:text-gray-800'
                        ]"
                    >
                        #{{ tag.name }}
                    </button>
                </div>
            </div>

            <!-- Clear All inside dropdown -->
            <div v-if="hasFilters()" class="mt-4 border-t border-gray-100 pt-3">
                <button
                    @click="emit('clearFilters')"
                    class="text-sm text-red-400 hover:text-red-600 transition"
                >
                    ✕ Clear all filters
                </button>
            </div>

        </div>

    </div>
</template>