<template>
    <div class="min-h-screen bg-white pb-20">
        <!-- Header -->
        <div class="sticky top-0 bg-white border-b border-gray-200 z-10">
            <div class="flex items-center justify-between px-4 py-3">
                <h1 class="text-lg font-bold text-gray-900">
                    {{ profileUser?.username || "yourusername" }}
                </h1>
                <button
                    v-if="isOwnProfile"
                    @click="showSettingsMenu = !showSettingsMenu"
                    class="text-gray-600 hover:text-gray-900 relative"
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
                            d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"
                        />
                    </svg>
                    <div
                        v-if="showSettingsMenu"
                        class="absolute right-0 top-full mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-2 z-50"
                        @click.stop
                    >
                        <button
                            @click="handleLogout"
                            :disabled="authLoading"
                            class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-50 transition-colors flex items-center gap-2"
                        >
                            <svg
                                class="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                                />
                            </svg>
                            <span>{{ authLoading ? 'Logging out...' : 'Logout' }}</span>
                        </button>
                    </div>
                </button>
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
                                :src="profileUser?.avatar_url || DEFAULT_AVATAR"
                                :alt="profileUser?.username || 'Profile'"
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
                            {{ profileUser?.username || "yourusername" }}
                        </h2>
                        <!-- Edit Button (only for own profile) -->
                        <button
                            v-if="isOwnProfile"
                            @click="showEditModal = true"
                            class="px-3 py-1.5 bg-gray-100 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-200"
                        >
                            Edit profil
                        </button>
                        <!-- Follow/Unfollow Button (only for other users) -->
                        <button
                            v-else-if="!isOwnProfile"
                            @click="handleFollowToggle"
                            :disabled="profileLoading"
                            class="px-4 py-1.5 rounded-lg text-sm font-medium transition-colors"
                            :class="profileData?.is_following
                                ? 'bg-gray-200 text-gray-900 hover:bg-gray-300'
                                : 'bg-gradient-to-r from-orange-500 to-pink-500 text-white hover:opacity-90'"
                        >
                            {{ profileData?.is_following ? 'Unfollow' : 'Follow' }}
                        </button>
                    </div>

                    <!-- Statistics -->
                    <div class="flex gap-6 mb-3">
                        <div>
                            <span class="font-bold text-gray-900">{{ posts.length }}</span>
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
                                profileUser?.display_name ||
                                profileUser?.username ||
                                "Full Name"
                            }}
                        </p>
                    </div>

                    <!-- Username Handle -->
                    <div class="mb-3">
                        <span
                            class="inline-block px-3 py-1 bg-gray-100 rounded-full text-sm text-gray-700"
                        >
                            @{{ profileUser?.username || "username" }}
                        </span>
                    </div>

                    <!-- Bio with Emojis -->
                    <div class="mb-3 text-sm text-gray-700">
                        <div v-if="profileUser?.bio" class="space-y-1">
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
                        v-if="profileUser?.bio && profileUser.bio.includes('http')"
                        class="mb-4"
                    >
                        <a
                            v-for="(url, index) in extractUrls(profileUser?.bio || '')"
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
            <div v-if="posts.length > 0" class="grid grid-cols-3 gap-1">
                <div
                    v-for="post in posts"
                    :key="post.id"
                    class="aspect-square bg-gray-200 rounded-sm overflow-hidden relative group cursor-pointer"
                    @click="openPostMenu(post)"
                >
                    <img
                        v-if="post.media && post.media.length > 0"
                        :src="post.media[0].url"
                        :alt="post.caption || 'Post'"
                        class="w-full h-full object-cover"
                    />
                    <div
                        v-else
                        class="w-full h-full bg-gray-200 flex items-center justify-center"
                    >
                        <svg
                            class="w-12 h-12 text-gray-400"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                            />
                        </svg>
                    </div>
                    <!-- Hover Overlay -->
                    <div
                        v-if="isPostOwner(post)"
                        class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-4"
                    >
                        <button
                            @click.stop="handleEditPost(post)"
                            class="text-white hover:text-orange-400 transition-colors"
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
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                                />
                            </svg>
                        </button>
                        <button
                            @click.stop="handleDeletePost(post)"
                            class="text-white hover:text-red-400 transition-colors"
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
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            <div
                v-else
                class="flex flex-col items-center justify-center py-12 text-gray-500"
            >
                <svg
                    class="w-16 h-16 mb-4 text-gray-300"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                    />
                </svg>
                <p class="text-lg font-medium">No posts yet</p>
                <p class="text-sm mt-1">Share your first photo!</p>
            </div>
        </div>

        <!-- Post Menu Modal -->
        <div
            v-if="selectedPost"
            class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-end justify-center"
            @click.self="selectedPost = null"
        >
            <div class="bg-white rounded-t-2xl w-full max-w-md">
                <button
                    v-if="isPostOwner(selectedPost)"
                    @click="handleEditPost(selectedPost)"
                    class="w-full text-left py-4 px-6 text-gray-900 font-semibold border-b border-gray-200 hover:bg-gray-50"
                >
                    Edit
                </button>
                <button
                    v-if="isPostOwner(selectedPost)"
                    @click="handleDeletePost(selectedPost)"
                    class="w-full text-left py-4 px-6 text-red-600 font-semibold border-b border-gray-200 hover:bg-gray-50"
                >
                    Delete
                </button>
                <button
                    @click="selectedPost = null"
                    class="w-full text-center py-4 px-6 text-gray-700 font-semibold"
                >
                    Cancel
                </button>
            </div>
        </div>

        <!-- Edit Post Modal -->
        <div
            v-if="showEditPostModal && postToEdit"
            class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4"
            @click.self="closeEditPostModal"
        >
            <div class="bg-white rounded-2xl w-full max-w-md p-6 max-h-[90vh] overflow-y-auto">
                <!-- Header -->
                <div class="flex items-center mb-6">
                    <button
                        @click="closeEditPostModal"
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
                    <h2 class="text-xl font-bold text-gray-900 flex-1 text-center">
                        Edit Post
                    </h2>
                    <div class="w-10"></div>
                </div>

                <form @submit.prevent="handleUpdatePost" class="space-y-6">
                    <!-- Post Images Preview -->
                    <div v-if="postToEdit.media && postToEdit.media.length > 0" class="grid grid-cols-3 gap-2 mb-4">
                        <div
                            v-for="(media, index) in postToEdit.media"
                            :key="media.id"
                            class="relative aspect-square rounded-lg overflow-hidden"
                        >
                            <img
                                :src="media.url"
                                :alt="`Post image ${index + 1}`"
                                class="w-full h-full object-cover"
                            />
                        </div>
                    </div>

                    <!-- Caption -->
                    <div>
                        <textarea
                            v-model="editPostForm.caption"
                            rows="4"
                            class="w-full px-4 py-3 border-2 border-orange-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-gradient-to-r from-orange-50 to-pink-50"
                            placeholder="Write a caption..."
                        ></textarea>
                    </div>

                    <!-- Visibility -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Visibility
                        </label>
                        <select
                            v-model="editPostForm.visibility"
                            class="w-full px-4 py-3 border-2 border-orange-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-gradient-to-r from-orange-50 to-pink-50"
                        >
                            <option value="public">Public</option>
                            <option value="followers">Followers</option>
                            <option value="private">Private</option>
                        </select>
                    </div>

                    <!-- Location -->
                    <div>
                        <input
                            v-model="editPostForm.location"
                            type="text"
                            class="w-full px-4 py-3 border-2 border-orange-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-gradient-to-r from-orange-50 to-pink-50"
                            placeholder="Location (optional)"
                        />
                    </div>

                    <!-- Error Message -->
                    <Alert
                        v-if="postError"
                        :message="postError"
                        type="error"
                    />

                    <!-- Save Button -->
                    <button
                        type="submit"
                        :disabled="postLoading"
                        class="w-full px-4 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-lg font-semibold hover:opacity-90 disabled:opacity-50 transition-opacity"
                    >
                        {{ postLoading ? "Saving..." : "Save Changes" }}
                    </button>
                </form>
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
                                            profileUser?.avatar_url ||
                                            DEFAULT_AVATAR
                                        "
                                        :alt="profileUser?.username || 'Profile'"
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
import { computed, ref, onMounted, onUnmounted, watch } from "vue";
import { usePage } from "@inertiajs/vue3";
import { useProfile } from "../composables/useProfile";
import { useAuth } from "../composables/useAuth";
import { usePost } from "../composables/usePost";
import { DEFAULT_AVATAR } from "../constants/avatar";
import BottomNavigation from "../Components/Layout/BottomNavigation.vue";
import Alert from "../Components/UI/Alert.vue";
import type { ProfileData } from "../types/profile";
import type { Post, UpdatePostData } from "../types/post";

const page = usePage();
const { user: authUser, fetchUser, setUser, logout, loading: authLoading } = useAuth();
const {
    updateProfile,
    getProfile,
    followUser,
    unfollowUser,
    loading: profileLoading,
    error: profileError,
} = useProfile();
const {
    getPostsByUserId,
    updatePost,
    deletePost,
    loading: postLoading,
    error: postError,
} = usePost();

// Get username from route params or use current user
const routeUsername = computed(() => {
    const props = page.props as any;
    return props.username || null;
});

// Prioritize authUser.value over Inertia props for real-time updates
const currentUser = computed(() => authUser.value || (page.props.auth as any)?.user);

// Profile user (can be current user or another user)
const profileUser = ref<any>(null);
const showEditModal = ref(false);
const showSettingsMenu = ref(false);
const selectedPost = ref<Post | null>(null);
const showEditPostModal = ref(false);
const postToEdit = ref<Post | null>(null);
const posts = ref<Post[]>([]);
const profileData = ref<{
    followers_count?: number;
    following_count?: number;
    is_following?: boolean;
}>({});

// Check if viewing own profile
const isOwnProfile = computed(() => {
    if (!currentUser.value || !profileUser.value) return false;
    return currentUser.value.id === profileUser.value.id;
});

const editForm = ref<ProfileData>({
    bio: "",
    avatar_url: "",
    avatar: null,
    display_name: "",
    username: "",
});

const avatarPreview = ref<string | null>(null);
const showFullBio = ref(false);

const editPostForm = ref<UpdatePostData>({
    caption: undefined,
    visibility: "public",
    location: undefined,
});

// Extract URLs from bio text
const extractUrls = (text: string): string[] => {
    const urlRegex = /(https?:\/\/[^\s]+)/g;
    return text.match(urlRegex) || [];
};

// Parse bio with emojis - simple emoji detection
const bioLines = computed(() => {
    if (!profileUser.value?.bio) return [];

    // Split by newline and filter empty lines
    const lines = profileUser.value.bio.split("\n").filter((line: string) => line.trim());

    // Parse each line to extract emoji if present
    const parsed = lines.map((line: string) => {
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
                authUser.value.display_name = updatedUser.display_name || undefined;
                authUser.value.bio = updatedUser.bio || undefined;
                authUser.value.avatar_url = updatedUser.avatar_url || undefined;
                authUser.value.is_active = updatedUser.is_active;
                authUser.value.is_verified = updatedUser.is_verified;
                authUser.value.updated_at = updatedUser.updated_at;
            } else {
                // If authUser is null, set it directly
                setUser(updatedUser);
            }

            // Update profileUser if viewing own profile
            if (isOwnProfile.value) {
                profileUser.value = { ...updatedUser };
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
    if (!profileUser.value?.username) return;

    try {
        const response = await getProfile(profileUser.value.username);
        if (response.success && response.data) {
            // Update profile user data
            profileUser.value = response.data.user;
            profileData.value = {
                followers_count: response.data.followers_count,
                following_count: response.data.following_count,
                is_following: response.data.is_following,
            };
        }
    } catch (err) {
        // Error handled by composable
    }
};

// Handle follow/unfollow toggle
const handleFollowToggle = async () => {
    if (!profileUser.value?.id) return;

    try {
        if (profileData.value?.is_following) {
            const response = await unfollowUser(profileUser.value.id);
            if (response.success) {
                profileData.value.is_following = false;
                profileData.value.followers_count = (profileData.value.followers_count || 1) - 1;
            }
        } else {
            const response = await followUser(profileUser.value.id);
            if (response.success) {
                profileData.value.is_following = true;
                profileData.value.followers_count = (profileData.value.followers_count || 0) + 1;
            }
        }
    } catch (err) {
        // Error already handled by composable
    }
};

watch(showEditModal, (isOpen: boolean) => {
    if (isOpen && profileUser.value) {
        // Reset form when modal opens
        editForm.value = {
            bio: profileUser.value.bio || "",
            avatar_url: profileUser.value.avatar_url || "",
            avatar: null,
            display_name: profileUser.value.display_name || "",
            username: profileUser.value.username || "",
        };
        avatarPreview.value = null;
    }
});

// Check if current user is the owner of a post
const isPostOwner = (post: Post | null): boolean => {
    if (!post || !currentUser.value) return false;
    return post.user_id === currentUser.value.id;
};

// Open post menu
const openPostMenu = (post: Post) => {
    if (isPostOwner(post)) {
        selectedPost.value = post;
    }
};

// Handle edit post
const handleEditPost = (post: Post) => {
    selectedPost.value = null;
    postToEdit.value = post;
    editPostForm.value = {
        caption: post.caption || undefined,
        visibility: post.visibility,
        location: post.location || undefined,
    };
    showEditPostModal.value = true;
};

// Close edit post modal
const closeEditPostModal = () => {
    showEditPostModal.value = false;
    postToEdit.value = null;
    editPostForm.value = {
        caption: "",
        visibility: "public",
        location: "",
    };
};

// Handle update post
const handleUpdatePost = async () => {
    if (!postToEdit.value) return;

    try {
        const response = await updatePost(postToEdit.value.id, editPostForm.value);
        if (response.success && response.data?.post) {
            // Update post in the list
            const index = posts.value.findIndex((p: Post) => p.id === postToEdit.value!.id);
            if (index !== -1) {
                posts.value[index] = response.data.post;
            }
            closeEditPostModal();
        }
    } catch (err) {
        // Error already handled by composable
    }
};

// Handle delete post
const handleDeletePost = async (post: Post) => {
    if (!confirm("Are you sure you want to delete this post?")) {
        selectedPost.value = null;
        return;
    }

    try {
        const response = await deletePost(post.id);
        if (response.success) {
            // Remove post from list
            posts.value = posts.value.filter((p: Post) => p.id !== post.id);
            selectedPost.value = null;
        }
    } catch (err) {
        // Error already handled by composable
    }
};

// Load user posts
const loadUserPosts = async () => {
    if (!profileUser.value?.id) return;

    try {
        const response = await getPostsByUserId(profileUser.value.id, 1, 100);
        if (response.success && response.data?.posts) {
            posts.value = response.data.posts;
        }
    } catch (err) {
        // Error handled by composable
    }
};

// Initialize profile based on route or current user
const initializeProfile = async () => {
    if (routeUsername.value) {
        // Load profile by username from route
        try {
            const response = await getProfile(routeUsername.value);
            if (response.success && response.data) {
                profileUser.value = response.data.user;
                profileData.value = {
                    followers_count: response.data.followers_count,
                    following_count: response.data.following_count,
                    is_following: response.data.is_following,
                };
                await loadUserPosts();
            }
        } catch (err) {
            // Error handled by composable
        }
    } else {
        // Load current user profile
        if (!currentUser.value) {
            await fetchUser();
        }
        if (currentUser.value) {
            profileUser.value = { ...currentUser.value };
            await loadProfileData();
            await loadUserPosts();
        }
    }
};

// Handle logout
const handleLogout = async () => {
    showSettingsMenu.value = false;
    try {
        await logout();
        // Logout function already handles navigation to /login
    } catch (err) {
        // Error already handled by composable
    }
};

// Close settings menu when clicking outside
const handleClickOutside = (event: MouseEvent) => {
    const target = event.target as HTMLElement;
    if (!target.closest('.relative')) {
        showSettingsMenu.value = false;
    }
};

onMounted(async () => {
    await initializeProfile();
    // Add click outside listener
    document.addEventListener('click', handleClickOutside);
});

// Cleanup listener on unmount
onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});

// Watch for route changes
watch(routeUsername, async () => {
    await initializeProfile();
});
</script>
