<template>
    <div class="min-h-screen bg-white pb-20">
        <!-- Header -->
        <div class="sticky top-0 bg-white border-b border-gray-200 z-10">
            <div class="flex items-center justify-between px-4 py-3">
                <h1 class="text-lg font-bold text-gray-900">InstaApp</h1>
                <div class="flex items-center gap-4">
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
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"
                        />
                    </svg>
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
                            d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"
                        />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Feed -->
        <div v-if="posts.length > 0" class="pb-4">
            <div v-for="post in posts" :key="post.id" class="border-b border-gray-200 pb-4 mb-4">
                <!-- Post Header -->
                <div class="flex items-center justify-between px-4 py-3">
                    <div class="flex items-center gap-3 cursor-pointer" @click="goToProfile(post.user?.username)">
                        <div
                            class="w-10 h-10 rounded-full bg-gradient-to-r from-orange-500 to-pink-500 p-0.5"
                        >
                            <div class="w-full h-full rounded-full bg-white p-0.5">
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
                                <span class="font-semibold text-gray-900">
                                    {{ post.user?.username || "username" }}
                                </span>
                                <svg
                                    v-if="post.user?.is_verified"
                                    class="w-4 h-4 text-blue-500"
                                    fill="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        d="M23 12l-2.44-2.78.34-3.68-3.61-.82-1.89-3.18L12 3 8.6 1.54 6.71 4.72l-3.61.82.34 3.68L1 12l2.44 2.78-.34 3.68 3.61.82 1.89 3.18L12 21l3.4 1.46 1.89-3.18 3.61-.82-.34-3.68L23 12zm-10 5l-5-5 1.41-1.41L12 14.17l3.59-3.58L17 12l-5 5z"
                                    />
                                </svg>
                            </div>
                            <span class="text-xs text-gray-500">
                                {{ formatTimeAgo(post.created_at) }}
                            </span>
                        </div>
                    </div>
                        <button
                            v-if="isPostOwner(post) && currentUser"
                            @click="showPostMenu(post)"
                            class="text-gray-600 hover:text-gray-900"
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
                                d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"
                            />
                        </svg>
                    </button>
                </div>

                <!-- Post Images (Slider) -->
                <div v-if="post.media && post.media.length > 0" class="mb-3">
                    <ImageSlider :media-list="post.media" />
                </div>

                <!-- Post Actions -->
                <div class="flex items-center justify-between px-4 mb-2">
                    <div class="flex items-center gap-4">
                        <button
                            v-if="currentUser"
                            @click="handleToggleLike(post)"
                            :disabled="likeLoading"
                            :class="[
                                'transition-colors',
                                post.is_liked
                                    ? 'text-red-500'
                                    : 'text-gray-900 hover:text-red-500',
                            ]"
                        >
                            <svg
                                v-if="post.is_liked"
                                class="w-6 h-6"
                                fill="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"
                                />
                            </svg>
                            <svg
                                v-else
                                class="w-6 h-6"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"
                                />
                            </svg>
                        </button>
                        <button class="text-gray-900">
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
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"
                                />
                            </svg>
                        </button>
                        <button class="text-gray-900">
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
                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"
                                />
                            </svg>
                        </button>
                    </div>
                    <button class="text-gray-900">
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
                                d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"
                            />
                        </svg>
                    </button>
                </div>

                <!-- Likes -->
                <div class="px-4 mb-1">
                    <span class="font-semibold text-gray-900">
                        {{ formatLikesCount(post.likes_count || 0) }} likes
                    </span>
                </div>

                <!-- Caption -->
                <div v-if="post.caption" class="px-4 mb-2">
                    <span class="font-semibold text-gray-900">
                        {{ post.user?.username || "username" }}
                    </span>
                    <span class="text-gray-900 ml-2">{{ post.caption }}</span>
                </div>

                <!-- Comments Section -->
                <div v-if="expandedComments[post.id]" class="border-t border-gray-200 pt-2">
                    <CommentList
                        :post-id="post.id"
                        :current-user-id="currentUser?.id"
                        @comment-created="handleCommentCreated"
                    />
                </div>

                <!-- View Comments / Add Comment -->
                <div class="px-4">
                    <button
                        v-if="!expandedComments[post.id]"
                        @click="toggleComments(post.id)"
                        class="text-gray-500 text-sm mb-2"
                    >
                        View all comments
                    </button>

                    <!-- Add Comment Form -->
                    <div v-if="currentUser" class="flex items-center gap-2">
                        <div
                            class="w-6 h-6 rounded-full bg-gradient-to-r from-orange-500 to-pink-500 p-0.5 flex-shrink-0"
                        >
                            <div class="w-full h-full rounded-full bg-white p-0.5">
                                <img
                                    :src="
                                        currentUser?.avatar_url ||
                                        DEFAULT_AVATAR
                                    "
                                    alt="Your profile"
                                    class="w-full h-full rounded-full object-cover"
                                />
                            </div>
                        </div>
                        <input
                            v-model="commentInputs[post.id]"
                            type="text"
                            placeholder="Add a comment..."
                            class="flex-1 text-sm text-gray-700 focus:outline-none border-b border-gray-300 focus:border-gray-500 pb-1"
                            @keyup.enter="handleAddComment(post)"
                        />
                        <button
                            @click="handleAddComment(post)"
                            :disabled="!commentInputs[post.id]?.trim() || commentLoading"
                            class="text-sm font-semibold text-blue-600 hover:text-blue-700 disabled:text-gray-400 disabled:cursor-not-allowed transition-colors"
                        >
                            Post
                        </button>
                    </div>
                    <div v-else class="text-sm text-gray-500 px-2 py-1">
                        Please login to comment
                    </div>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div v-else class="flex flex-col items-center justify-center py-20 px-4">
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
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                />
            </svg>
            <p class="text-gray-500 text-center">No posts yet. Start following people to see their posts!</p>
        </div>

        <!-- Post Menu Modal -->
        <div
            v-if="selectedPost"
            class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-end justify-center"
            @click.self="selectedPost = null"
        >
            <div class="bg-white rounded-t-2xl w-full max-w-md p-4">
                <button
                    v-if="isPostOwner(selectedPost)"
                    @click="handleEditPost(selectedPost)"
                    class="w-full text-left py-3 px-4 text-red-600 font-semibold border-b border-gray-200"
                >
                    Edit
                </button>
                <button
                    v-if="isPostOwner(selectedPost)"
                    @click="handleDeletePost(selectedPost)"
                    class="w-full text-left py-3 px-4 text-red-600 font-semibold"
                >
                    Delete
                </button>
                <button
                    @click="selectedPost = null"
                    class="w-full text-center py-3 px-4 text-gray-700 font-semibold border-t border-gray-200 mt-2"
                >
                    Cancel
                </button>
            </div>
        </div>

        <!-- Bottom Navigation -->
        <BottomNavigation />
    </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from "vue";
import { usePage, router } from "@inertiajs/vue3";
import { usePost } from "../composables/usePost";
import { useAuth } from "../composables/useAuth";
import { useLike } from "../composables/useLike";
import { useComment } from "../composables/useComment";
import { DEFAULT_AVATAR } from "../constants/avatar";
import type { Post } from "../types/post";
import BottomNavigation from "../Components/Layout/BottomNavigation.vue";
import ImageSlider from "../Components/Post/ImageSlider.vue";
import CommentList from "../Components/Post/CommentList.vue";

defineOptions({
    layout: null,
});

const page = usePage();
const { user: authUser } = useAuth();
const { getFeed, deletePost, loading: postLoading, error: postError } = usePost();
const { toggleLike, loading: likeLoading } = useLike();
const { createComment, loading: commentLoading } = useComment();

const posts = ref<Post[]>([]);
const selectedPost = ref<Post | null>(null);
const expandedComments = ref<Record<number, boolean>>({});
const commentInputs = ref<Record<number, string>>({});
const commentListRefs = ref<Record<number, any>>({});

const currentUser = computed(() => page.props.auth?.user || authUser.value);

const isPostOwner = (post: Post): boolean => {
    return currentUser.value?.id === post.user_id;
};

const formatTimeAgo = (dateString: string): string => {
    const date = new Date(dateString);
    const now = new Date();
    const diffInSeconds = Math.floor((now.getTime() - date.getTime()) / 1000);

    if (diffInSeconds < 60) return "just now";
    if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)}m ago`;
    if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)}h ago`;
    if (diffInSeconds < 604800) return `${Math.floor(diffInSeconds / 86400)}d ago`;
    return date.toLocaleDateString();
};

const formatLikesCount = (count: number): string => {
    if (count >= 1000000) {
        return (count / 1000000).toFixed(1) + 'M';
    }
    if (count >= 1000) {
        return (count / 1000).toFixed(1) + 'K';
    }
    return count.toString();
};

const handleToggleLike = async (post: Post) => {
    try {
        const response = await toggleLike(post.id);
        if (response.success && response.data) {
            // Update post immediately (realtime)
            const postIndex = posts.value.findIndex((p) => p.id === post.id);
            if (postIndex !== -1) {
                posts.value[postIndex].is_liked = response.data.is_liked;
                posts.value[postIndex].likes_count = response.data.likes_count;
            }
        }
    } catch (err) {
        // Error already handled by composable
    }
};

const toggleComments = (postId: number) => {
    expandedComments.value[postId] = !expandedComments.value[postId];
};

const handleAddComment = async (post: Post) => {
    const content = commentInputs.value[post.id]?.trim();
    if (!content) return;

    try {
        const response = await createComment(post.id, { content });
        if (response.success) {
            // Clear input
            commentInputs.value[post.id] = "";
            // Expand comments if not already expanded
            if (!expandedComments.value[post.id]) {
                expandedComments.value[post.id] = true;
            }
            // Reload comments
            if (commentListRefs.value[post.id]) {
                commentListRefs.value[post.id].loadComments();
            }
        }
    } catch (err) {
        // Error already handled by composable
    }
};

const handleCommentCreated = () => {
    // Comments will be reloaded by CommentList component
};

const showPostMenu = (post: Post) => {
    selectedPost.value = post;
};

const handleEditPost = (post: Post) => {
    selectedPost.value = null;
    // Navigate to edit post page
    // router.visit(`/posts/${post.id}/edit`);
};

const handleDeletePost = async (post: Post) => {
    if (!confirm("Are you sure you want to delete this post?")) {
        selectedPost.value = null;
        return;
    }

    try {
        const response = await deletePost(post.id);
        if (response.success) {
            // Remove post from list
            posts.value = posts.value.filter((p) => p.id !== post.id);
            selectedPost.value = null;
        }
    } catch (err) {
        // Error already handled by composable
    }
};

const loadFeed = async () => {
    try {
        const response = await getFeed(1, 15);
        if (response.success && response.data?.posts) {
            posts.value = response.data.posts;
        }
    } catch (err) {
        // Error handled by composable
    }
};

const goToProfile = (username?: string) => {
    if (username) {
        router.visit(`/profile/${username}`);
    }
};

onMounted(() => {
    loadFeed();
});
</script>

