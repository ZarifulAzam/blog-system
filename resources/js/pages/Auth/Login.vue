<script setup>
import GuestLayout from '@/layouts/GuestLayout.vue'
import InputField from '@/components/InputField.vue'
import ButtonSet from '@/components/ButtonSet.vue'
import { Link, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

const form = useForm({
    email:    '',
    password: '',
})

const showPassword = ref(false)

const submit = () => {
    form.post(route('login.store'))
}
</script>

<template>
    <GuestLayout>
        <div class="flex min-h-screen items-center justify-center px-4">
            <div class="w-full max-w-md rounded-lg bg-white p-8 shadow">

                <h1 class="mb-2 text-center text-2xl font-bold">Login</h1>
                <p class="mb-6 text-center text-sm text-gray-500">
                    Continue where you left off.
                </p>

                <form @submit.prevent="submit">

                    <InputField
                        id="login-email"
                        label="Email"
                        type="email"
                        placeholder="Enter your email"
                        v-model="form.email"
                        :error="form.errors.email"
                        autocomplete="email"
                        autofocus
                    />

                    <InputField
                        id="login-password"
                        label="Password"
                        :type="showPassword ? 'text' : 'password'"
                        placeholder="Enter your password"
                        v-model="form.password"
                        :error="form.errors.password"
                        autocomplete="current-password"
                    />

                    <!-- Show Password -->
                    <label class="-mt-2 mb-4 flex items-center gap-2 text-sm text-gray-600">
                        <input
                            v-model="showPassword"
                            type="checkbox"
                            class="h-4 w-4 rounded border-gray-300 text-blue-600 focus-visible:ring-blue-600"
                        />
                        Show password
                    </label>

                    <!-- ✅ ButtonSet consistent with Register -->
                    <ButtonSet
                        submitText="Login"
                        :loading="form.processing"
                    />

                </form>

                <p class="mt-4 text-center text-sm">
                    Don't have an account?
                    <Link
                        :href="route('register')"
                        prefetch
                        class="text-blue-600 hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2"
                    >
                        Register
                    </Link>
                </p>

            </div>
        </div>
    </GuestLayout>
</template>