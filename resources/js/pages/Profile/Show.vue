<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import Card from '@/components/Card.vue'
import { Link } from '@inertiajs/vue3'
import { PencilSquareIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
    user: Object,
    posts: {
        type:    Array,
        default: () => [],
    },
})
</script>

<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto p-6">

            <!-- Profile Header Card -->
            <div class="bg-white border rounded-lg shadow-sm p-6 mb-6">
                <div class="flex items-center gap-6">

                    <!-- Avatar -->
                    <div class="relative">
                        <img
                            v-if="user.avatar"
                            :src="`/storage/${user.avatar}`"
                            class="w-24 h-24 rounded-full object-cover border-4 border-blue-400"
                        />
                        <div
                            v-else
                            class="w-24 h-24 rounded-full bg-blue-500 flex items-center justify-center border-4 border-blue-400"
                        >
                            <span class="text-white text-3xl font-bold">
                                {{ user.name.charAt(0).toUpperCase() }}
                            </span>
                        </div>
                    </div>

                    <!-- User Info -->
                    <div class="flex-1">
                        <h1 class="text-2xl font-bold">{{ user.name }}</h1>
                        <p class="text-gray-500">{{ user.email }}</p>
                        <p class="text-gray-400 text-sm mt-1">
                            {{ posts.length }} {{ posts.length === 1 ? 'post' : 'posts' }}
                        </p>
                    </div>

                    <!-- ✅ Edit button uses Link -->
                    <Link
                        :href="route('profile.edit')"
                        prefetch
                        class="inline-flex items-center gap-2 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2"
                    >
                        <PencilSquareIcon class="w-4 h-4" />
                        Edit Profile
                    </Link>

                </div>
            </div>

            <!-- User Posts -->
            <h2 class="text-xl font-bold mb-4">My Posts</h2>

            <!-- No posts -->
            <div v-if="posts.length === 0" class="text-center text-gray-500 py-10">
                <p>You have not created any posts yet!</p>
                <!-- ✅ Link instead of <a> -->
                <Link
                    :href="route('posts.create')"
                    prefetch
                    class="mt-2 inline-block text-blue-500 hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2"
                >
                    Create your first post!
                </Link>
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