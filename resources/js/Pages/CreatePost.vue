<template>
    <div class="min-h-screen bg-white pb-20">
        <!-- Header -->
        <div class="sticky top-0 bg-white border-b border-gray-200 z-10">
            <div class="flex items-center justify-between px-4 py-3">
                <button
                    @click="router.visit('/')"
                    class="text-gray-600 hover:text-gray-900"
                >
                    <svg
                        class="w-6 h-6"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M15 19l-7-7 7-7"
                        />
                    </svg>
                </button>
                <h1 class="text-lg font-bold text-gray-900">New Post</h1>
                <button
                    @click="handleCreatePost"
                    :disabled="postLoading || selectedImages.length === 0"
                    class="px-4 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-lg text-sm font-semibold hover:opacity-90 disabled:opacity-50 transition-opacity"
                >
                    Share
                </button>
            </div>
        </div>

        <!-- Content -->
        <div class="px-4 py-6">
            <!-- Image Selection Area -->
            <div
                @click="triggerFileInput"
                class="w-full border-2 border-dashed border-orange-300 rounded-lg p-8 mb-6 cursor-pointer hover:border-orange-400 transition-colors bg-gradient-to-r from-orange-50 to-pink-50"
            >
                <input
                    ref="fileInput"
                    type="file"
                    multiple
                    accept="image/*"
                    @change="handleImageSelect"
                    class="hidden"
                />
                <div class="flex flex-col items-center justify-center">
                    <svg
                        class="w-16 h-16 text-gray-400 mb-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"
                        />
                    </svg>
                    <p class="text-gray-600 font-medium">Tap to select photo</p>
                </div>
            </div>

            <!-- Selected Images Preview -->
            <div v-if="selectedImages.length > 0" class="mb-6">
                <div class="grid grid-cols-3 gap-2">
                    <div
                        v-for="(image, index) in imagePreviews"
                        :key="index"
                        class="relative aspect-square rounded-lg overflow-hidden"
                    >
                        <img
                            :src="image"
                            :alt="`Selected image ${index + 1}`"
                            class="w-full h-full object-cover"
                        />
                        <button
                            @click="removeImage(index)"
                            class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600"
                        >
                            <svg
                                class="w-4 h-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"
                                />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Caption Input -->
            <div class="mb-4">
                <textarea
                    v-model="form.caption"
                    rows="4"
                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 resize-none"
                    placeholder="Write a caption..."
                ></textarea>
            </div>

            <!-- Visibility Selector -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Visibility
                </label>
                <select
                    v-model="form.visibility"
                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                >
                    <option value="public">Public</option>
                    <option value="followers">Followers</option>
                    <option value="private">Private</option>
                </select>
            </div>

            <!-- Location Input -->
            <div class="mb-4">
                <input
                    v-model="form.location"
                    type="text"
                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                    placeholder="Add location (optional)"
                />
            </div>

            <!-- Error Message -->
            <Alert
                v-if="postError"
                :message="postError"
                type="error"
            />
        </div>

        <!-- Bottom Navigation -->
        <BottomNavigation />
    </div>
</template>

<script setup lang="ts">
import { ref } from "vue";
import { router } from "@inertiajs/vue3";
import { usePost } from "../composables/usePost";
import type { CreatePostData } from "../types/post";
import BottomNavigation from "../Components/Layout/BottomNavigation.vue";
import Alert from "../Components/UI/Alert.vue";

defineOptions({
    layout: null,
});

const { createPost, loading: postLoading, error: postError } = usePost();

const fileInput = ref<HTMLInputElement | null>(null);
const selectedImages = ref<File[]>([]);
const imagePreviews = ref<string[]>([]);

const form = ref<CreatePostData>({
    caption: "",
    visibility: "public",
    location: "",
    images: [],
});

const triggerFileInput = () => {
    fileInput.value?.click();
};

const handleImageSelect = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const files = target.files;

    if (files && files.length > 0) {
        // Limit to 10 images
        const maxImages = 10;
        const filesArray = Array.from(files).slice(0, maxImages - selectedImages.value.length);

        filesArray.forEach((file) => {
            if (file.type.startsWith("image/")) {
                selectedImages.value.push(file);
                // Create preview
                const reader = new FileReader();
                reader.onload = (e) => {
                    imagePreviews.value.push(e.target?.result as string);
                };
                reader.readAsDataURL(file);
            }
        });

        // Update form images
        form.value.images = selectedImages.value;
    }
};

const removeImage = (index: number) => {
    selectedImages.value.splice(index, 1);
    imagePreviews.value.splice(index, 1);
    form.value.images = selectedImages.value;
};

const handleCreatePost = async () => {
    if (selectedImages.value.length === 0) {
        return;
    }

    try {
        form.value.images = selectedImages.value;
        const response = await createPost(form.value);

        if (response.success) {
            // Redirect to feed or profile
            router.visit("/");
        }
    } catch (err) {
        // Error already handled by composable
    }
};
</script>

