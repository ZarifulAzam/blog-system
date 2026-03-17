<script setup>
import { Link, useForm, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import {
    ClockIcon,
    FolderIcon,
    TagIcon,
    EyeIcon,
    PencilSquareIcon,
    TrashIcon,
} from '@heroicons/vue/24/outline'

defineProps({
    post: Object,
})

const page = usePage()
const user = computed(() => page.props.auth.user)

// ✅ Delete uses POST form
// Because DELETE request needs form submission!
const deleteForm = useForm({})
const deletePost = (postId) => {
    if (confirm('Are you sure you want to delete this post?')) {
        deleteForm.delete(route('posts.destroy', postId))
    }
}
</script>

<template>
    <div class="border rounded-lg mb-4 shadow-sm overflow-hidden hover:shadow-md transition">

        <!-- Image with timestamp -->
        <div v-if="post.image" class="relative">
            <img
                :src="`/storage/${post.image}`"
                class="w-full h-48 object-cover"
            />
            <span class="absolute top-2 right-2 flex items-center gap-1 bg-black/50 text-white text-xs px-3 py-1 rounded-full backdrop-blur-sm">
                <ClockIcon class="w-3 h-3" />
                {{ post.human_date }}
            </span>
        </div>

        <div class="p-4">

            <!-- Title + timestamp when no image -->
            <div class="flex justify-between items-start">
                <h2 class="text-xl font-semibold">{{ post.title }}</h2>
                <span
                    v-if="!post.image"
                    class="flex items-center gap-1 text-xs text-gray-400 bg-gray-100 px-3 py-1 rounded-full ml-2 whitespace-nowrap"
                >
                    <ClockIcon class="w-3 h-3" />
                    {{ post.human_date }}
                </span>
            </div>

            <!-- ✅ Category Badge -->
            <div class="mt-2" v-if="post.category">
                <span class="inline-flex items-center gap-1 bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">
                    <FolderIcon class="w-3 h-3" />
                    {{ post.category.name }}
                </span>
            </div>

            <!-- Meta -->
            <p class="text-gray-500 text-sm mt-2">
                By {{ post.user.name }}
            </p>

            <!-- ✅ Tags -->
            <div v-if="post.tags && post.tags.length > 0" class="flex flex-wrap gap-1 mt-2">
                <span
                    v-for="tag in post.tags"
                    :key="tag.id"
                    class="inline-flex items-center gap-1 bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-full"
                >
                    <TagIcon class="w-3 h-3" />
                    {{ tag.name }}
                </span>
            </div>

            <!-- Content Preview -->
            <p class="text-gray-600 mt-2">{{ post.content.substring(0, 150) }}...</p>

            <!-- ✅ Buttons -->
            <div class="mt-4 flex gap-2">

                <!-- View -->
                <Link
                    :href="route('posts.show', post.id)"
                    class="inline-flex items-center gap-1 bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 text-sm transition"
                >
                    <EyeIcon class="w-4 h-4" />
                    View
                </Link>

                <!-- Edit (only post owner) -->
                <Link
                    v-if="user && user.id === post.user_id"
                    :href="route('posts.edit', post.id)"
                    class="inline-flex items-center gap-1 bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 text-sm transition"
                >
                    <PencilSquareIcon class="w-4 h-4" />
                    Edit
                </Link>

                <!-- ✅ Delete (only post owner) -->
                <button
                    v-if="user && user.id === post.user_id"
                    @click="deletePost(post.id)"
                    :disabled="deleteForm.processing"
                    class="inline-flex items-center gap-1 bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm transition disabled:opacity-50"
                >
                    <TrashIcon class="w-4 h-4" />
                    Delete
                </button>

            </div>

        </div>
    </div>
</template>