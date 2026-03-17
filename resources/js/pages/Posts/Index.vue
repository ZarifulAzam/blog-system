<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import Card from '@/components/Card.vue'
import Search from '@/components/Search.vue'
import { Link, router } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import { PencilSquareIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
    posts:      Array,
    search:     String,
    categories: Array,
    tags:       Array,
    filters:    Object,
})

const search = ref(props.search || '')

// ✅ Debounce search
let timeout = null
watch(search, (value) => {
    clearTimeout(timeout)
    timeout = setTimeout(() => {
        router.get(route('posts.index'), {
            search:   value,
            category: props.filters.category,
            tag:      props.filters.tag,
        }, { preserveState: true, replace: true })
    }, 300)
})

const filterCategory = (slug) => {
    router.get(route('posts.index'), {
        search:   search.value,
        category: props.filters.category === slug ? null : slug,
        tag:      props.filters.tag,
    }, { preserveState: true, replace: true })
}

const filterTag = (slug) => {
    router.get(route('posts.index'), {
        search:   search.value,
        category: props.filters.category,
        tag:      props.filters.tag === slug ? null : slug,
    }, { preserveState: true, replace: true })
}

const clearFilters = () => {
    search.value = ''
    router.get(route('posts.index'), {}, {
        preserveState: true,
        replace:       true,
    })
}

const removeCategory = () => {
    router.get(route('posts.index'), {
        search: search.value,
        tag:    props.filters.tag,
    }, { preserveState: true, replace: true })
}

const removeTag = () => {
    router.get(route('posts.index'), {
        search:   search.value,
        category: props.filters.category,
    }, { preserveState: true, replace: true })
}
</script>

<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto p-6">

            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">Posts</h1>

                <!-- ✅ Link instead of <a> -->
                <Link
                    :href="route('posts.create')"
                    prefetch
                    class="inline-flex items-center gap-2 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2"
                >
                    <PencilSquareIcon class="w-4 h-4" />
                    Create Post
                </Link>
            </div>

            <!-- Search Component -->
            <Search
                v-model="search"
                :categories="categories"
                :tags="tags"
                :filters="filters"
                @filterCategory="filterCategory"
                @filterTag="filterTag"
                @clearFilters="clearFilters"
                @removeCategory="removeCategory"
                @removeTag="removeTag"
                class="mb-6"
            />

            <!-- Results Count -->
            <p class="text-sm text-gray-400 mb-4">
                {{ posts.length }} {{ posts.length === 1 ? 'post' : 'posts' }} found
            </p>

            <!-- No posts -->
            <div v-if="posts.length === 0" class="text-center text-gray-500 py-10">
                <p>No posts found!</p>
                <button
                    @click="clearFilters"
                    class="mt-2 text-blue-500 hover:underline text-sm"
                >
                    Clear filters
                </button>
            </div>

            <!-- Posts -->
            <Card
                v-for="post in posts"
                :key="post.id"
                :post="post"
            />

        </div>
    </AppLayout>
</template>