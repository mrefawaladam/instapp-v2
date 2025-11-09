<template>
    <div class="min-h-screen bg-white pb-20">
        <!-- Header -->
        <div class="sticky top-0 bg-white border-b border-gray-200 z-10">
            <div class="px-4 py-3">
                <h1 class="text-lg font-bold text-gray-900">Search</h1>
            </div>
        </div>

        <!-- Search Input -->
        <div class="px-4 py-4 border-b border-gray-200">
            <div class="relative">
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Search users and posts..."
                    class="w-full px-4 py-2 pl-10 pr-4 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                    @input="handleSearch"
                />
                <svg
                    class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                    />
                </svg>
                <button
                    v-if="searchQuery"
                    @click="clearSearch"
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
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
                            d="M6 18L18 6M6 6l12 12"
                        />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Search Tabs -->
        <div v-if="searchQuery" class="flex border-b border-gray-200">
            <button
                @click="activeTab = 'all'"
                :class="[
                    'flex-1 py-3 text-center font-medium text-sm',
                    activeTab === 'all'
                        ? 'text-orange-500 border-b-2 border-orange-500'
                        : 'text-gray-600',
                ]"
            >
                All
            </button>
            <button
                @click="activeTab = 'users'"
                :class="[
                    'flex-1 py-3 text-center font-medium text-sm',
                    activeTab === 'users'
                        ? 'text-orange-500 border-b-2 border-orange-500'
                        : 'text-gray-600',
                ]"
            >
                Users
            </button>
            <button
                @click="activeTab = 'posts'"
                :class="[
                    'flex-1 py-3 text-center font-medium text-sm',
                    activeTab === 'posts'
                        ? 'text-orange-500 border-b-2 border-orange-500'
                        : 'text-gray-600',
                ]"
            >
                Posts
            </button>
        </div>

        <!-- Loading -->
        <div v-if="loading" class="flex justify-center items-center py-20">
            <div class="text-gray-500">Searching...</div>
        </div>

        <!-- Error -->
        <div v-else-if="error" class="px-4 py-8 text-center text-red-500">
            {{ error }}
        </div>

        <!-- Search Results -->
        <div v-else-if="searchQuery && !loading" class="pb-4">
            <!-- Users Results -->
            <div
                v-if="
                    (activeTab === 'all' || activeTab === 'users') &&
                    searchResults.users &&
                    searchResults.users.length > 0
                "
                class="mb-6"
            >
                <div class="px-4 py-2 bg-gray-50">
                    <h2 class="text-sm font-semibold text-gray-700">
                        Users ({{ searchResults.users_pagination?.total || 0 }})
                    </h2>
                </div>
                <div class="divide-y divide-gray-200">
                    <div
                        v-for="user in searchResults.users"
                        :key="user.id"
                        class="px-4 py-3 hover:bg-gray-50 cursor-pointer"
                        @click="goToProfile(user.username)"
                    >
                        <div class="flex items-center gap-3">
                            <div
                                class="w-12 h-12 rounded-full bg-gradient-to-r from-orange-500 to-pink-500 p-0.5 flex-shrink-0"
                            >
                                <div
                                    class="w-full h-full rounded-full bg-white p-0.5"
                                >
                                    <img
                                        :src="user.avatar_url || DEFAULT_AVATAR"
                                        :alt="user.username"
                                        class="w-full h-full rounded-full object-cover"
                                    />
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-gray-900">{{
                                        user.username
                                    }}</span>
                                    <svg
                                        v-if="user.is_verified"
                                        class="w-4 h-4 text-blue-500"
                                        fill="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"
                                        />
                                    </svg>
                                </div>
                                <p
                                    v-if="user.display_name"
                                    class="text-sm text-gray-600"
                                >
                                    {{ user.display_name }}
                                </p>
                                <p
                                    v-if="user.bio"
                                    class="text-xs text-gray-500 mt-1 line-clamp-1"
                                >
                                    {{ user.bio }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Posts Results -->
            <div
                v-if="
                    (activeTab === 'all' || activeTab === 'posts') &&
                    searchResults.posts &&
                    searchResults.posts.length > 0
                "
            >
                <div class="px-4 py-2 bg-gray-50">
                    <h2 class="text-sm font-semibold text-gray-700">
                        Posts ({{ searchResults.posts_pagination?.total || 0 }})
                    </h2>
                </div>
                <div class="divide-y divide-gray-200">
                    <div
                        v-for="post in searchResults.posts"
                        :key="post.id"
                        class="border-b border-gray-200 pb-4 mb-4"
                    >
                        <!-- Post Header -->
                        <div
                            class="flex items-center justify-between px-4 py-3"
                        >
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-full bg-gradient-to-r from-orange-500 to-pink-500 p-0.5"
                                >
                                    <div
                                        class="w-full h-full rounded-full bg-white p-0.5"
                                    >
                                        <img
                                            :src="
                                                post.user?.avatar_url ||
                                                DEFAULT_AVATAR
                                            "
                                            :alt="post.user?.username || 'User'"
                                            class="w-full h-full rounded-full object-cover"
                                        />
                                    </div>
                                </div>
                                <div>
                                    <div class="flex items-center gap-1">
                                        <span
                                            class="font-semibold text-gray-900"
                                        >
                                            {{
                                                post.user?.username ||
                                                "username"
                                            }}
                                        </span>
                                        <svg
                                            v-if="post.user?.is_verified"
                                            class="w-4 h-4 text-blue-500"
                                            fill="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"
                                            />
                                        </svg>
                                    </div>
                                    <span class="text-xs text-gray-500">
                                        {{ formatTimeAgo(post.created_at) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Post Images -->
                        <div
                            v-if="post.media && post.media.length > 0"
                            class="mb-3"
                        >
                            <ImageSlider :media-list="post.media" />
                        </div>

                        <!-- Caption -->
                        <div v-if="post.caption" class="px-4 mb-2">
                            <span class="font-semibold text-gray-900">
                                {{ post.user?.username || "username" }}
                            </span>
                            <span class="text-gray-900 ml-2">{{
                                post.caption
                            }}</span>
                        </div>

                        <!-- Likes Count -->
                        <div v-if="post.likes_count" class="px-4 mb-2">
                            <span class="font-semibold text-gray-900">
                                {{ formatLikesCount(post.likes_count) }} likes
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div
                v-if="
                    searchQuery &&
                    !loading &&
                    (!searchResults.users ||
                        searchResults.users.length === 0) &&
                    (!searchResults.posts || searchResults.posts.length === 0)
                "
                class="flex flex-col items-center justify-center py-20 px-4"
            >
                <svg
                    class="w-16 h-16 text-gray-300 mb-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                    />
                </svg>
                <p class="text-gray-500 text-center">
                    No results found for "{{ searchQuery }}"
                </p>
            </div>
        </div>

        <!-- Initial State -->
        <div
            v-else
            class="flex flex-col items-center justify-center py-20 px-4"
        >
            <svg
                class="w-16 h-16 text-gray-300 mb-4"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                />
            </svg>
            <p class="text-gray-500 text-center">Search for users and posts</p>
        </div>

        <BottomNavigation />
    </div>
</template>

<script setup lang="ts">
import { ref, watch } from "vue";
import { router } from "@inertiajs/vue3";
import { useSearch } from "../composables/useSearch";
import { DEFAULT_AVATAR } from "../constants/avatar";
import BottomNavigation from "../Components/Layout/BottomNavigation.vue";
import ImageSlider from "../Components/Post/ImageSlider.vue";
import type { SearchResponse } from "../types/search";

defineOptions({
    layout: null,
});

const { search, loading, error } = useSearch();
const searchQuery = ref("");
const activeTab = ref<"all" | "users" | "posts">("all");
const searchResults = ref<{
    users?: any[];
    posts?: any[];
    users_pagination?: any;
    posts_pagination?: any;
}>({});

let searchTimeout: ReturnType<typeof setTimeout> | null = null;

const handleSearch = () => {
    if (searchTimeout) {
        clearTimeout(searchTimeout);
    }

    if (!searchQuery.value.trim()) {
        searchResults.value = {};
        return;
    }

    searchTimeout = setTimeout(async () => {
        try {
            const type = activeTab.value === "all" ? "all" : activeTab.value;
            const response = await search(searchQuery.value.trim(), type);

            if (response.success && response.data) {
                searchResults.value = response.data;
            }
        } catch (err) {}
    }, 500);
};

watch(activeTab, () => {
    if (searchQuery.value.trim()) {
        handleSearch();
    }
});

const clearSearch = () => {
    searchQuery.value = "";
    searchResults.value = {};
};

const goToProfile = (username: string) => {
    router.visit(`/profile/${username}`);
};

const formatTimeAgo = (dateString: string): string => {
    const date = new Date(dateString);
    const now = new Date();
    const diffInSeconds = Math.floor((now.getTime() - date.getTime()) / 1000);

    if (diffInSeconds < 60) return "just now";
    if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)}m ago`;
    if (diffInSeconds < 86400)
        return `${Math.floor(diffInSeconds / 3600)}h ago`;
    if (diffInSeconds < 604800)
        return `${Math.floor(diffInSeconds / 86400)}d ago`;
    return date.toLocaleDateString();
};

const formatLikesCount = (count: number): string => {
    if (count >= 1000000) {
        return (count / 1000000).toFixed(1) + "M";
    }
    if (count >= 1000) {
        return (count / 1000).toFixed(1) + "K";
    }
    return count.toString();
};
</script>
