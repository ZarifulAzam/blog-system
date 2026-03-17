<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import InputField from '@/components/InputField.vue'
import Dropdown from '@/components/Dropdown.vue'
import Tags from '@/components/Tags.vue'
import ButtonSet from '@/components/ButtonSet.vue'
import { useForm } from '@inertiajs/vue3'
import { ref } from 'vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
    post:       Object,
    categories: Array,
    tags:       Array,
})

const form = useForm({
    title:        props.post.title,
    content:      props.post.content,
    image:        null,
    remove_image: false,
    category_id:  props.post.category_id,
    tags:         props.post.tags.map(tag => tag.id),
    _method:      'PUT',
})

const imagePreview = ref(
    props.post.image ? `/storage/${props.post.image}` : null
)

const handleImage = (e) => {
    const file = e.target.files[0]
    form.image = file
    imagePreview.value = URL.createObjectURL(file)
    form.remove_image = false
}

const removeImage = () => {
    form.image = null
    imagePreview.value = null
    form.remove_image = true
}

const submit = () => {
    form.post(route('posts.update', props.post.id), {
        forceFormData: true,
    })
}
</script>

<template>
    <AppLayout>
        <div class="max-w-2xl mx-auto p-6">
            <h1 class="text-2xl font-bold mb-6">Edit Post</h1>

            <form @submit.prevent="submit" enctype="multipart/form-data">

                <!-- Title -->
                <InputField
                    label="Title"
                    type="text"
                    placeholder="Enter title"
                    v-model="form.title"
                    :error="form.errors.title"
                />

                <!-- Category -->
                <Dropdown
                    :categories="categories"
                    v-model="form.category_id"
                    :error="form.errors.category_id"
                />

                <!-- Tags -->
                <Tags
                    :tags="tags"
                    v-model="form.tags"
                    :error="form.errors.tags"
                />

                <!-- ✅ Content uses InputField type="textarea" -->
                <InputField
                    label="Content"
                    type="textarea"
                    placeholder="Write your post content..."
                    v-model="form.content"
                    :error="form.errors.content"
                    rows="6"
                />

                <!-- Image Upload -->
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Image
                    </label>

                    <div v-if="imagePreview" class="relative inline-block mb-2">
                        <img :src="imagePreview" class="w-full h-48 object-cover rounded" />
                        <!-- ✅ XMarkIcon instead of emoji -->
                        <button
                            type="button"
                            @click="removeImage"
                            class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600"
                        >
                            <XMarkIcon class="w-4 h-4" />
                        </button>
                    </div>

                    <input
                        v-if="!imagePreview"
                        type="file"
                        accept="image/*"
                        @change="handleImage"
                        class="text-sm text-gray-500"
                    />

                    <p v-if="form.errors.image" class="text-red-500 text-sm mt-1">
                        {{ form.errors.image }}
                    </p>
                </div>

                <!-- ✅ ButtonSet instead of inline buttons -->
                <ButtonSet
                    submitText="Update Post"
                    :cancelRoute="route('posts.index')"
                    :loading="form.processing"
                />

            </form>
        </div>
    </AppLayout>
</template>