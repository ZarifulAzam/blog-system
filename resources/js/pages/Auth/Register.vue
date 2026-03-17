<script setup>
import GuestLayout from '@/layouts/GuestLayout.vue'
import InputField from '@/components/InputField.vue'
import ButtonSet from '@/components/ButtonSet.vue'
import { Link, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

const form = useForm({
    name:                  '',
    email:                 '',
    password:              '',
    password_confirmation: '',
})

const showPassword = ref(false)

const submit = () => {
    form.post(route('register.store'))
}
</script>

<template>
    <GuestLayout>
        <div class="flex min-h-screen items-center justify-center px-4">
            <div class="w-full max-w-md rounded-lg bg-white p-8 shadow">

                <h1 class="mb-2 text-center text-2xl font-bold">Register</h1>
                <p class="mb-6 text-center text-sm text-gray-500">
                    Create your account once, then start posting.
                </p>

                <form @submit.prevent="submit">

                    <InputField
                        id="register-name"
                        label="Name"
                        type="text"
                        placeholder="Enter your name"
                        v-model="form.name"
                        :error="form.errors.name"
                        autocomplete="name"
                        autofocus
                    />

                    <InputField
                        id="register-email"
                        label="Email"
                        type="email"
                        placeholder="Enter your email"
                        v-model="form.email"
                        :error="form.errors.email"
                        autocomplete="email"
                    />

                    <InputField
                        id="register-password"
                        label="Password"
                        :type="showPassword ? 'text' : 'password'"
                        placeholder="Enter your password"
                        v-model="form.password"
                        :error="form.errors.password"
                        autocomplete="new-password"
                    />

                    <InputField
                        id="register-password-confirmation"
                        label="Confirm Password"
                        :type="showPassword ? 'text' : 'password'"
                        placeholder="Confirm your password"
                        v-model="form.password_confirmation"
                        autocomplete="new-password"
                    />

                    <!-- Show Password -->
                    <label class="-mt-2 mb-4 flex items-center gap-2 text-sm text-gray-600">
                        <input
                            v-model="showPassword"
                            type="checkbox"
                            class="h-4 w-4 rounded border-gray-300 text-blue-600 focus-visible:ring-blue-600"
                        />
                        Show passwords
                    </label>

                    <ButtonSet
                        submitText="Register"
                        :loading="form.processing"
                    />

                </form>

                <p class="mt-4 text-center text-sm">
                    Already have an account?
                    <Link
                        :href="route('login')"
                        prefetch
                        class="text-blue-600 hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2"
                    >
                        Login
                    </Link>
                </p>

            </div>
        </div>
    </GuestLayout>
</template>