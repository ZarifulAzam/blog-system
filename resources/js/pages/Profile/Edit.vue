<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import InputField from '@/components/InputField.vue'
import ButtonSet from '@/components/ButtonSet.vue'
import { Link, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'

const props = defineProps(['user'])

// ✅ Form 1: Profile info
const form = useForm({
    name:          props.user.name,
    email:         props.user.email,
    avatar:        null,
    remove_avatar: false,
    _method:       'PUT',
})

const avatarPreview = ref(
    props.user.avatar ? `/storage/${props.user.avatar}` : null
)

const handleAvatar = (e) => {
    const file = e.target.files[0]
    form.avatar = file
    avatarPreview.value = URL.createObjectURL(file)
    form.remove_avatar = false
}

const removeAvatar = () => {
    form.avatar = null
    avatarPreview.value = null
    form.remove_avatar = true
}

const submitProfile = () => {
    form.post(route('profile.update'), {
        forceFormData: true,
    })
}

// ✅ Form 2: Password change
const passwordForm = useForm({
    current_password:      '',
    password:              '',
    password_confirmation: '',
    _method:               'PUT',
})

const submitPassword = () => {
    passwordForm.post(route('profile.password'), {
        forceFormData: true,
        onSuccess: () => passwordForm.reset(),
    })
}
</script>

<template>
    <AppLayout>
        <div class="max-w-2xl mx-auto p-6">

            <!-- ✅ Back link uses Link -->
            <Link
                :href="route('profile.show')"
                prefetch
                class="inline-flex items-center gap-1 text-blue-500 hover:underline mb-6 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2"
            >
                ← Back to Profile
            </Link>

            <!-- Form 1: Update Profile Info -->
            <div class="bg-white border rounded-lg shadow-sm p-6 mb-6">
                <h2 class="text-xl font-bold mb-4">Update Profile</h2>

                <form @submit.prevent="submitProfile" enctype="multipart/form-data">

                    <!-- Avatar Upload -->
                    <div class="mb-6 flex flex-col items-center gap-4">

                        <div class="relative">
                            <img
                                v-if="avatarPreview"
                                :src="avatarPreview"
                                class="w-24 h-24 rounded-full object-cover border-4 border-blue-400"
                            />
                            <div
                                v-else
                                class="w-24 h-24 rounded-full bg-blue-500 flex items-center justify-center border-4 border-blue-400"
                            >
                                <span class="text-white text-3xl font-bold">
                                    {{ form.name.charAt(0).toUpperCase() }}
                                </span>
                            </div>

                            <!-- ✅ XMarkIcon instead of emoji -->
                            <button
                                v-if="avatarPreview"
                                type="button"
                                @click="removeAvatar"
                                class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600"
                            >
                                <XMarkIcon class="w-4 h-4" />
                            </button>
                        </div>

                        <input
                            v-if="!avatarPreview"
                            type="file"
                            accept="image/*"
                            @change="handleAvatar"
                            class="text-sm text-gray-500"
                        />

                        <span v-if="form.errors.avatar" class="text-red-500 text-sm">
                            {{ form.errors.avatar }}
                        </span>

                    </div>

                    <InputField
                        label="Name"
                        type="text"
                        placeholder="Enter your name"
                        v-model="form.name"
                        :error="form.errors.name"
                    />

                    <InputField
                        label="Email"
                        type="email"
                        placeholder="Enter your email"
                        v-model="form.email"
                        :error="form.errors.email"
                    />

                    <ButtonSet
                        submitText="Update Profile"
                        :cancelRoute="route('profile.show')"
                        :loading="form.processing"
                    />

                </form>
            </div>

            <!-- Form 2: Change Password -->
            <div class="bg-white border rounded-lg shadow-sm p-6">
                <h2 class="text-xl font-bold mb-4">Change Password</h2>

                <form @submit.prevent="submitPassword">

                    <InputField
                        label="Current Password"
                        type="password"
                        placeholder="Enter current password"
                        v-model="passwordForm.current_password"
                        :error="passwordForm.errors.current_password"
                    />

                    <InputField
                        label="New Password"
                        type="password"
                        placeholder="Enter new password"
                        v-model="passwordForm.password"
                        :error="passwordForm.errors.password"
                    />

                    <InputField
                        label="Confirm New Password"
                        type="password"
                        placeholder="Confirm new password"
                        v-model="passwordForm.password_confirmation"
                        :error="passwordForm.errors.password_confirmation"
                    />

                    <ButtonSet
                        submitText="Change Password"
                        :cancelRoute="route('profile.show')"
                        :loading="passwordForm.processing"
                    />

                </form>
            </div>

        </div>
    </AppLayout>
</template>