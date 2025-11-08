<template>
    <div class="flex gap-3 mb-3">
        <!-- Avatar -->
        <div
            class="w-8 h-8 rounded-full bg-gradient-to-r from-orange-500 to-pink-500 p-0.5 flex-shrink-0"
        >
            <div class="w-full h-full rounded-full bg-white p-0.5">
                <img
                    :src="
                        comment.user?.avatar_url ||
                        DEFAULT_AVATAR
                    "
                    :alt="comment.user?.username || 'User'"
                    class="w-full h-full rounded-full object-cover"
                />
            </div>
        </div>

        <!-- Comment Content -->
        <div class="flex-1 min-w-0">
            <div class="bg-gray-100 rounded-lg px-3 py-2 mb-1">
                <div class="flex items-center gap-2 mb-1">
                    <span class="font-semibold text-sm text-gray-900">
                        {{ comment.user?.username || "username" }}
                    </span>
                    <span class="text-xs text-gray-500">
                        {{ formatTimeAgo(comment.created_at) }}
                    </span>
                </div>
                <p v-if="!isEditing" class="text-sm text-gray-900">
                    {{ comment.content }}
                </p>
                <div v-else class="space-y-2">
                    <textarea
                        v-model="editContent"
                        rows="2"
                        class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-orange-500 resize-none"
                    ></textarea>
                    <div class="flex gap-2">
                        <button
                            @click="handleSave"
                            class="text-xs text-blue-600 font-semibold"
                        >
                            Save
                        </button>
                        <button
                            @click="cancelEdit"
                            class="text-xs text-gray-600"
                        >
                            Cancel
                        </button>
                    </div>
                </div>
            </div>

            <!-- Actions (only for authenticated users) -->
            <div v-if="!isEditing && currentUserId" class="flex items-center gap-4 text-xs text-gray-500">
                <button
                    @click="handleLike"
                    class="hover:text-gray-900"
                >
                    Like
                </button>
                <button
                    @click="toggleReply"
                    class="hover:text-gray-900"
                >
                    Reply
                </button>
                <button
                    v-if="isCommentOwner"
                    @click="startEdit"
                    class="hover:text-gray-900"
                >
                    Edit
                </button>
                <button
                    v-if="isCommentOwner"
                    @click="handleDelete"
                    class="hover:text-red-600"
                >
                    Delete
                </button>
            </div>

            <!-- Reply Form (only for authenticated users) -->
            <div v-if="showReplyForm && currentUserId" class="mt-2">
                <div class="flex gap-2">
                    <input
                        v-model="replyContent"
                        type="text"
                        placeholder="Add a reply..."
                        class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
                        @keyup.enter="handleReply"
                    />
                    <button
                        @click="handleReply"
                        class="px-4 py-2 text-sm font-semibold text-blue-600 hover:text-blue-700"
                    >
                        Post
                    </button>
                </div>
            </div>

            <!-- Nested Replies -->
            <div v-if="comment.replies && comment.replies.length > 0" class="mt-2 ml-4">
                <CommentItem
                    v-for="reply in comment.replies"
                    :key="reply.id"
                    :comment="reply"
                    :current-user-id="currentUserId"
                    @reply="handleNestedReply"
                    @update="handleUpdate"
                    @delete="handleDelete"
                />
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, computed } from "vue";
import { DEFAULT_AVATAR } from "../../constants/avatar";
import type { Comment } from "../../types/comment";

interface Props {
    comment: Comment;
    currentUserId?: number | null;
}

const props = defineProps<Props>();

const emit = defineEmits<{
    reply: [commentId: number, content: string];
    update: [commentId: number, content: string];
    delete: [commentId: number];
}>();

const isEditing = ref(false);
const editContent = ref("");
const showReplyForm = ref(false);
const replyContent = ref("");

const isCommentOwner = computed(() => {
    return props.currentUserId === props.comment.user_id;
});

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

const startEdit = () => {
    editContent.value = props.comment.content;
    isEditing.value = true;
};

const cancelEdit = () => {
    isEditing.value = false;
    editContent.value = "";
};

const handleSave = () => {
    if (editContent.value.trim()) {
        emit("update", props.comment.id, editContent.value.trim());
        isEditing.value = false;
    }
};

const toggleReply = () => {
    showReplyForm.value = !showReplyForm.value;
    if (!showReplyForm.value) {
        replyContent.value = "";
    }
};

const handleReply = () => {
    if (replyContent.value.trim()) {
        emit("reply", props.comment.id, replyContent.value.trim());
        replyContent.value = "";
        showReplyForm.value = false;
    }
};

const handleNestedReply = (parentId: number, content: string) => {
    emit("reply", parentId, content);
};

const handleUpdate = (commentId: number, content: string) => {
    emit("update", commentId, content);
};

const handleDelete = () => {
    if (confirm("Are you sure you want to delete this comment?")) {
        emit("delete", props.comment.id);
    }
};

const handleLike = () => {
    // TODO: Implement like functionality for comments
};
</script>

