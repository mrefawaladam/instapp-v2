<template>
    <div class="min-h-screen bg-white pb-20">
        <!-- Header -->
        <div class="sticky top-0 bg-white border-b border-gray-200 z-10">
            <div class="flex items-center justify-between px-4 py-3">
                <h1 class="text-lg font-bold text-gray-900">
                    {{ user?.username || "yourusername" }}
                </h1>
                <svg
                    class="w-6 h-6 text-gray-600"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"
                    />
                </svg>
            </div>
        </div>

        <!-- Profile Info -->
        <div class="px-4 py-6">
            <!-- Profile Layout: Picture Left, Details Right -->
            <div class="flex gap-4 mb-6">
                <!-- Left: Profile Picture -->
                <div class="relative flex-shrink-0">
                    <div
                        class="w-24 h-24 rounded-full bg-gradient-to-r from-orange-500 to-pink-500 p-0.5"
                    >
                        <div class="w-full h-full rounded-full bg-white p-0.5">
                            <img
                                :src="
                                    user?.avatar_url ||
                                    'https://via.placeholder.com/96'
                                "
                                :alt="user?.username || 'Profile'"
                                class="w-full h-full rounded-full object-cover"
                            />
                        </div>
                    </div>
                </div>

                <!-- Right: Profile Details -->
                <div class="flex-1 min-w-0">
                    <!-- Username and Actions -->
                    <div class="flex items-center gap-2 mb-3 flex-wrap">
                        <h2 class="text-lg font-bold text-gray-900">
                            {{ user?.username || "yourusername" }}
                        </h2>
                        <button
                            @click="showEditModal = true"
                            class="px-3 py-1.5 bg-gray-100 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-200"
                        >
                            Edit profil
                        </button>
                    </div>

                    <!-- Statistics -->
                    <div class="flex gap-6 mb-3">
                        <div>
                            <span class="font-bold text-gray-900">120</span>
                            <span class="text-gray-600 ml-1">kiriman</span>
                        </div>
                        <div>
                            <span class="font-bold text-gray-900">
                                {{ profileData?.followers_count || 0 }}
                            </span>
                            <span class="text-gray-600 ml-1">pengikut</span>
                        </div>
                        <div>
                            <span class="font-bold text-gray-900">
                                {{ profileData?.following_count || 0 }}
                            </span>
                            <span class="text-gray-600 ml-1">diikuti</span>
                        </div>
                    </div>

                    <!-- Full Name -->
                    <div class="mb-2">
                        <p class="font-semibold text-gray-900">
                            {{
                                user?.display_name ||
                                user?.username ||
                                "Full Name"
                            }}
                        </p>
                    </div>

                    <!-- Username Handle -->
                    <div class="mb-3">
                        <span
                            class="inline-block px-3 py-1 bg-gray-100 rounded-full text-sm text-gray-700"
                        >
                            @{{ user?.username || "username" }}
                        </span>
                    </div>

                    <!-- Bio with Emojis -->
                    <div class="mb-3 text-sm text-gray-700">
                        <div v-if="user?.bio" class="space-y-1">
                            <div
                                v-for="(line, index) in bioLines"
                                :key="index"
                                class="flex items-center gap-1"
                            >
                                <span v-if="line.emoji">{{ line.emoji }}</span>
                                <span>{{ line.text }}</span>
                            </div>
                            <button
                                v-if="bioLines.length > 3"
                                class="text-gray-500 text-xs mt-1"
                                @click="showFullBio = !showFullBio"
                            >
                                {{
                                    showFullBio ? "Sembunyikan" : "selengkapnya"
                                }}
                            </button>
                        </div>
                        <div v-else class="text-gray-500">
                            Situs Web E-commerce
                        </div>
                    </div>

                    <!-- Website Link (if available in future) -->
                    <div
                        v-if="user?.bio && user.bio.includes('http')"
                        class="mb-4"
                    >
                        <a
                            v-for="(url, index) in extractUrls(user.bio)"
                            :key="index"
                            :href="url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="text-blue-600 text-sm hover:underline flex items-center gap-1"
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
                                    d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"
                                />
                            </svg>
                            {{ url }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Posts Grid -->
            <div class="grid grid-cols-3 gap-1">
                <div
                    v-for="i in 9"
                    :key="i"
                    class="aspect-square bg-gray-200 rounded-sm overflow-hidden"
                >
                    <img
                        :src="`https://picsum.photos/400/400?random=${i}`"
                        :alt="`Post ${i}`"
                        class="w-full h-full object-cover"
                    />
                </div>
            </div>
        </div>

        <!-- Edit Profile Modal -->
        <div
            v-if="showEditModal"
            class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4"
            @click.self="showEditModal = false"
        >
            <div class="bg-white rounded-2xl w-full max-w-md p-6">
                <!-- Header -->
                <div class="flex items-center mb-6">
                    <button
                        @click="showEditModal = false"
                        class="mr-4 text-gray-600 hover:text-gray-900"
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
                    <h2
                        class="text-xl font-bold text-gray-900 flex-1 text-center"
                    >
                        Edit Profile
                    </h2>
                    <div class="w-10"></div>
                    <!-- Spacer for centering -->
                </div>

                <form @submit.prevent="handleUpdateProfile" class="space-y-6">
                    <!-- Profile Picture Upload -->
                    <div class="flex justify-center">
                        <div class="relative">
                            <div
                                class="w-32 h-32 rounded-full bg-gradient-to-r from-orange-500 to-pink-500 p-0.5"
                            >
                                <div
                                    class="w-full h-full rounded-full bg-white p-0.5"
                                >
                                    <img
                                        :src="
                                            avatarPreview ||
                                            user?.avatar_url ||
                                            'https://via.placeholder.com/128'
                                        "
                                        :alt="user?.username || 'Profile'"
                                        class="w-full h-full rounded-full object-cover"
                                    />
                                </div>
                            </div>
                            <!-- Camera Icon Button -->
                            <label
                                class="absolute bottom-0 right-0 w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center cursor-pointer hover:bg-gray-700 transition-colors"
                            >
                                <input
                                    type="file"
                                    accept="image/*"
                                    @change="handleAvatarChange"
                                    class="hidden"
                                />
                                <svg
                                    class="w-5 h-5 text-white"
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
                            </label>
                        </div>
                    </div>

                    <!-- Username -->
                    <div>
                        <input
                            v-model="editForm.username"
                            type="text"
                            class="w-full px-4 py-3 border-2 border-orange-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-gradient-to-r from-orange-50 to-pink-50"
                            placeholder="Username"
                        />
                    </div>

                    <!-- Bio -->
                    <div>
                        <textarea
                            v-model="editForm.bio"
                            rows="3"
                            class="w-full px-4 py-3 border-2 border-orange-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-gradient-to-r from-orange-50 to-pink-50"
                            placeholder="Bio"
                        ></textarea>
                    </div>

                    <!-- Display Name -->
                    <div>
                        <input
                            v-model="editForm.display_name"
                            type="text"
                            class="w-full px-4 py-3 border-2 border-orange-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-gradient-to-r from-orange-50 to-pink-50"
                            placeholder="Name"
                        />
                    </div>

                    <!-- Error Message -->
                    <Alert
                        v-if="profileError"
                        :message="profileError"
                        type="error"
                    />

                    <!-- Save Button -->
                    <button
                        type="submit"
                        :disabled="profileLoading"
                        class="w-full px-4 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-lg font-semibold hover:opacity-90 disabled:opacity-50 transition-opacity"
                    >
                        {{ profileLoading ? "Saving..." : "Save Changes" }}
                    </button>
                </form>
            </div>
        </div>

        <!-- Bottom Navigation -->
        <BottomNavigation />
    </div>
</template>

<script setup lang="ts">
import { computed, ref, onMounted, watch } from "vue";
import { usePage } from "@inertiajs/vue3";
import { useProfile } from "../composables/useProfile";
import { useAuth } from "../composables/useAuth";
import BottomNavigation from "../Components/Layout/BottomNavigation.vue";
import Alert from "../Components/UI/Alert.vue";
import type { ProfileData } from "../types/profile";

const page = usePage();
const { user: authUser, fetchUser, setUser } = useAuth();
const {
    updateProfile,
    getProfile,
    loading: profileLoading,
    error: profileError,
} = useProfile();

// Prioritize authUser.value over Inertia props for real-time updates
const user = computed(() => authUser.value || page.props.auth?.user);
const showEditModal = ref(false);
const profileData = ref<{
    followers_count?: number;
    following_count?: number;
    is_following?: boolean;
}>({});

const editForm = ref<ProfileData>({
    bio: "",
    avatar_url: "",
    avatar: null,
    display_name: "",
    username: "",
});

const avatarPreview = ref<string | null>(null);
const showFullBio = ref(false);

// Extract URLs from bio text
const extractUrls = (text: string): string[] => {
    const urlRegex = /(https?:\/\/[^\s]+)/g;
    return text.match(urlRegex) || [];
};

// Parse bio with emojis - simple emoji detection
const bioLines = computed(() => {
    if (!user.value?.bio) return [];

    // Split by newline and filter empty lines
    const lines = user.value.bio.split("\n").filter((line) => line.trim());

    // Parse each line to extract emoji if present
    const parsed = lines.map((line) => {
        const trimmed = line.trim();
        // Simple emoji detection - check first character
        const firstChar = trimmed.charAt(0);
        // Check if first character is likely an emoji (wide unicode range)
        const isEmoji =
            /[\u{1F300}-\u{1F9FF}\u{2600}-\u{26FF}\u{2700}-\u{27BF}\u{1F600}-\u{1F64F}\u{1F680}-\u{1F6FF}]/u.test(
                firstChar
            );

        if (isEmoji) {
            // Extract emoji (could be multiple chars for complex emojis)
            const emojiMatch = trimmed.match(
                /^([\u{1F300}-\u{1F9FF}\u{2600}-\u{26FF}\u{2700}-\u{27BF}\u{1F600}-\u{1F64F}\u{1F680}-\u{1F6FF}]+)/u
            );
            if (emojiMatch) {
                return {
                    emoji: emojiMatch[0],
                    text: trimmed.substring(emojiMatch[0].length).trim(),
                };
            }
        }
        return { emoji: null, text: trimmed };
    });

    // Show first 3 lines by default, all if expanded
    return showFullBio.value ? parsed : parsed.slice(0, 3);
});

const handleAvatarChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];

    if (file) {
        editForm.value.avatar = file;
        // Create preview
        const reader = new FileReader();
        reader.onload = (e) => {
            avatarPreview.value = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    }
};

const handleUpdateProfile = async () => {
    try {
        const response = await updateProfile(editForm.value);
        if (response.success && response.data && response.data.user) {
            // Update user data immediately from response (no need to fetch again)
            const updatedUser = response.data.user;

            // Update authUser with new data
            if (authUser.value) {
                // Update all fields from response
                authUser.value.id = updatedUser.id;
                authUser.value.username = updatedUser.username;
                authUser.value.email = updatedUser.email;
                authUser.value.display_name = updatedUser.display_name || null;
                authUser.value.bio = updatedUser.bio || null;
                authUser.value.avatar_url = updatedUser.avatar_url || null;
                authUser.value.is_active = updatedUser.is_active;
                authUser.value.is_verified = updatedUser.is_verified;
                authUser.value.updated_at = updatedUser.updated_at;
            } else {
                // If authUser is null, set it directly
                setUser(updatedUser);
            }

            // Close modal and reset form
            showEditModal.value = false;
            avatarPreview.value = null;
            editForm.value.avatar = null;

            // Reload profile data (followers, following counts)
            await loadProfileData();
        }
    } catch (err) {
        // Error already handled by composable
    }
};

const loadProfileData = async () => {
    if (user.value?.username) {
        try {
            const response = await getProfile(user.value.username);
            if (response.success && response.data) {
                profileData.value = {
                    followers_count: response.data.followers_count,
                    following_count: response.data.following_count,
                    is_following: response.data.is_following,
                };
            }
        } catch (err) {
            // Error handled by composable
        }
    }
};

watch(
    user,
    (newUser) => {
        if (newUser) {
            editForm.value = {
                bio: newUser.bio || "",
                avatar_url: newUser.avatar_url || "",
                avatar: null,
                display_name: newUser.display_name || "",
                username: newUser.username || "",
            };
            avatarPreview.value = null;
            loadProfileData();
        }
    },
    { immediate: true }
);

watch(showEditModal, (isOpen) => {
    if (isOpen && user.value) {
        // Reset form when modal opens
        editForm.value = {
            bio: user.value.bio || "",
            avatar_url: user.value.avatar_url || "",
            avatar: null,
            display_name: user.value.display_name || "",
            username: user.value.username || "",
        };
        avatarPreview.value = null;
    }
});

onMounted(async () => {
    if (!user.value) {
        await fetchUser();
    }
    await loadProfileData();
});
</script>
