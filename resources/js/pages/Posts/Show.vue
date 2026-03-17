<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, useForm, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import {
    ArrowLeftIcon,
    ClockIcon,
    UserIcon,
    FolderIcon,
    TagIcon,
    PencilSquareIcon,
    TrashIcon,
} from '@heroicons/vue/24/outline'

const props = defineProps(['post'])

const page    = usePage()
const user    = computed(() => page.props.auth.user)
const isOwner = computed(() => user.value && user.value.id === props.post.user_id)

const form = useForm({})

const deletePost = () => {
    if (confirm('Are you sure you want to delete this post?')) {
        form.delete(route('posts.destroy', props.post.id))
    }
}
</script>

<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto p-6">

            <!-- ✅ Back link uses Link -->
            <div class="mb-6">
                <Link
                    :href="route('posts.index')"
                    prefetch
                    class="inline-flex items-center gap-1 text-blue-500 hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2"
                >
                    <ArrowLeftIcon class="w-4 h-4" />
                    Back to Posts
                </Link>
            </div>

            <div class="border rounded-lg p-6 shadow-sm bg-white">

                <!-- Image -->
                <img
                    v-if="post.image"
                    :src="`/storage/${post.image}`"
                    class="w-full h-64 object-cover rounded-lg mb-6"
                />

                <!-- Title -->
                <h1 class="text-3xl font-bold mb-4">{{ post.title }}</h1>

                <!-- Meta -->
                <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-4">

                    <!-- Author -->
                    <span class="flex items-center gap-1">
                        <UserIcon class="w-4 h-4" />
                        {{ post.user.name }}
                    </span>

                    <!-- Date -->
                    <span class="flex items-center gap-1">
                        <ClockIcon class="w-4 h-4" />
                        {{ post.human_date }}
                    </span>

                    <!-- ✅ Category -->
                    <span
                        v-if="post.category"
                        class="inline-flex items-center gap-1 bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full"
                    >
                        <FolderIcon class="w-3 h-3" />
                        {{ post.category.name }}
                    </span>

                </div>

                <!-- ✅ Tags -->
                <div v-if="post.tags && post.tags.length > 0" class="flex flex-wrap gap-2 mb-6">
                    <span
                        v-for="tag in post.tags"
                        :key="tag.id"
                        class="inline-flex items-center gap-1 bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-full"
                    >
                        <TagIcon class="w-3 h-3" />
                        {{ tag.name }}
                    </span>
                </div>

                <!-- Divider -->
                <div class="border-t border-gray-100 mb-6" />

                <!-- Content -->
                <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                    {{ post.content }}
                </p>

                <!-- ✅ Owner buttons use Link + heroicons -->
                <div v-if="isOwner" class="mt-6 flex gap-2">
                    <Link
                        :href="route('posts.edit', post.id)"
                        prefetch
                        class="inline-flex items-center gap-1 bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-500 focus-visible:ring-offset-2"
                    >
                        <PencilSquareIcon class="w-4 h-4" />
                        Edit
                    </Link>
                    <button
                        @click="deletePost"
                        :disabled="form.processing"
                        class="inline-flex items-center gap-1 bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition disabled:opacity-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2"
                    >
                        <TrashIcon class="w-4 h-4" />
                        Delete
                    </button>
                </div>

            </div>
        </div>
    </AppLayout>
</template>