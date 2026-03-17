<script setup>
import Navbar from '@/components/Navbar.vue'
import { Link, usePage } from '@inertiajs/vue3'
import { computed, onMounted } from 'vue'
import AOS from 'aos'
import 'aos/dist/aos.css'
import {
    BookOpenIcon,
    PencilSquareIcon,
    ShieldCheckIcon,
    ArrowRightIcon,
} from '@heroicons/vue/24/outline'

const page = usePage()
const user = computed(() => page.props.auth.user)

const primaryActionClass =
    'inline-flex items-center gap-2 rounded-lg px-8 py-3 text-lg font-medium transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2'

const secondaryActionClass =
    'inline-flex items-center gap-2 rounded-lg border border-blue-500 bg-white px-8 py-3 text-lg font-medium text-blue-600 transition hover:bg-blue-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2'

// ✅ Simple AOS init
onMounted(() => {
    AOS.init({
        duration: 600,
        once:     true,
    })
})
</script>

<template>
    <div class="min-h-screen bg-gray-50">

        <a
            href="#welcome-main"
            class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-white focus:px-3 focus:py-2 focus:text-sm focus:font-medium focus:text-blue-700 focus:shadow"
        >
            Skip to main content
        </a>

        <!-- ✅ Navbar Component -->
        <Navbar />

        <!-- ✅ Hero Section (same concept, slightly improved) -->
        <main id="welcome-main" class="flex flex-col items-center justify-center px-6 py-24 text-center">

            <h1
                data-aos="fade-up"
                class="text-5xl font-bold text-gray-800 mb-6"
            >
                Welcome to Blog System
            </h1>

            <p
                data-aos="fade-up"
                data-aos-delay="100"
                class="text-xl text-gray-500 mb-10 max-w-xl"
            >
                Read community posts, then publish your own ideas in a few clicks.
            </p>

            <div
                data-aos="fade-up"
                data-aos-delay="200"
                class="flex flex-wrap justify-center gap-4"
            >
                <Link
                    :href="route('posts.index')"
                    prefetch
                    :class="`${primaryActionClass} bg-blue-600 text-white hover:bg-blue-700`"
                >
                    <BookOpenIcon class="w-5 h-5" />
                    Read Posts
                </Link>

                <Link
                    v-if="!user"
                    :href="route('register')"
                    prefetch
                    :class="secondaryActionClass"
                >
                    Get Started
                    <ArrowRightIcon class="w-5 h-5" />
                </Link>

                <Link
                    v-else
                    :href="route('posts.create')"
                    prefetch
                    :class="secondaryActionClass"
                >
                    Write A Post
                    <PencilSquareIcon class="w-5 h-5" />
                </Link>
            </div>

        </main>

        <!-- ✅ Features Section (same 3 cards, improved slightly) -->
        <div class="max-w-4xl mx-auto px-6 pb-24 grid grid-cols-1 md:grid-cols-3 gap-6">

            <div
                data-aos="fade-up"
                data-aos-delay="0"
                class="rounded-lg bg-white p-6 text-center shadow transition hover:-translate-y-0.5 hover:shadow-md"
            >
                <div class="flex justify-center mb-4">
                    <div class="w-12 h-12 bg-blue-100 text-blue-500 rounded-xl flex items-center justify-center">
                        <BookOpenIcon class="w-6 h-6" />
                    </div>
                </div>
                <h3 class="text-lg font-bold mb-2">Read Posts</h3>
                <p class="text-gray-500 text-sm">Browse and read amazing posts from our community.</p>
            </div>

            <div
                data-aos="fade-up"
                data-aos-delay="100"
                class="rounded-lg bg-white p-6 text-center shadow transition hover:-translate-y-0.5 hover:shadow-md"
            >
                <div class="flex justify-center mb-4">
                    <div class="w-12 h-12 bg-indigo-100 text-indigo-500 rounded-xl flex items-center justify-center">
                        <PencilSquareIcon class="w-6 h-6" />
                    </div>
                </div>
                <h3 class="text-lg font-bold mb-2">Write Posts</h3>
                <p class="text-gray-500 text-sm">Share your thoughts and ideas with the world!</p>
            </div>

            <div
                data-aos="fade-up"
                data-aos-delay="200"
                class="rounded-lg bg-white p-6 text-center shadow transition hover:-translate-y-0.5 hover:shadow-md"
            >
                <div class="flex justify-center mb-4">
                    <div class="w-12 h-12 bg-green-100 text-green-500 rounded-xl flex items-center justify-center">
                        <ShieldCheckIcon class="w-6 h-6" />
                    </div>
                </div>
                <h3 class="text-lg font-bold mb-2">Secure Account</h3>
                <p class="text-gray-500 text-sm">Your account is safe and secure with us!</p>
            </div>

        </div>

        <!-- ✅ Simple Footer -->
        <footer class="border-t border-gray-200 py-6 text-center text-sm text-gray-400">
            © {{ new Date().getFullYear() }} MyBlog. Built with Laravel + Vue.
        </footer>

    </div>
</template>