<script setup>
import { Link, useForm, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

// ✅ usePage() gives access to shared props
// auth.user is shared from HandleInertiaRequests.php
const page = usePage()
const user = computed(() => page.props.auth.user)

// ✅ useForm for logout
// We use form instead of direct link because
// logout is a POST request not a GET request!
const logoutForm = useForm({})
const logout = () => logoutForm.post(route('logout'))
</script>

<template>
    <nav class="bg-white border-b px-6 py-4">
        <div class="max-w-4xl mx-auto flex justify-between items-center">

            <!-- Logo -->
            <Link
                :href="route('posts.index')"
                prefetch
                class="rounded text-xl font-bold text-blue-500 transition hover:text-blue-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2"
            >
                MyBlog
            </Link>

            <!-- Right side -->
            <div class="flex items-center gap-4">

                <!-- Logged in -->
                <template v-if="user">

                    <!-- ✅ Profile link with avatar -->
                    <Link
                        :href="route('profile.show')"
                        prefetch
                        class="flex items-center gap-2 rounded transition hover:opacity-80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2"
                    >
                        <!-- Avatar -->
                        <img
                            v-if="user.avatar"
                            :src="`/storage/${user.avatar}`"
                            class="w-8 h-8 rounded-full object-cover border-2 border-blue-400"
                        />

                        <!-- Fallback initials -->
                        <div
                            v-else
                            class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center border-2 border-blue-400"
                        >
                            <span class="text-white text-sm font-bold">
                                {{ user.name.charAt(0).toUpperCase() }}
                            </span>
                        </div>

                        <span class="text-gray-700 text-sm font-medium">{{ user.name }}</span>
                    </Link>

                    <!-- Logout -->
                    <button
                        @click="logout"
                        class="rounded bg-red-500 px-4 py-2 text-sm text-white transition hover:bg-red-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2"
                    >
                        Logout
                    </button>

                </template>

                <!-- Guest -->
                <template v-else>
                    <Link
                        :href="route('login')"
                        prefetch
                        class="rounded text-gray-600 transition hover:text-blue-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2"
                    >
                        Login
                    </Link>
                    <Link
                        :href="route('register')"
                        prefetch
                        class="rounded bg-blue-500 px-4 py-2 text-white transition hover:bg-blue-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2"
                    >
                        Register
                    </Link>
                </template>

            </div>
        </div>
    </nav>
</template>