<template>
    <div class="px-4 py-2 space-y-2">
        <!-- Comments List -->
        <div v-if="comments.length > 0">
            <CommentItem
                v-for="comment in comments"
                :key="comment.id"
                :comment="comment"
                :current-user-id="currentUserId"
                @reply="handleReply"
                @update="handleUpdate"
                @delete="handleDelete"
            />
        </div>

        <!-- Empty State -->
        <div v-else class="text-center py-4">
            <p class="text-gray-500 text-sm">No comments yet. Be the first to comment!</p>
        </div>

        <!-- Loading -->
        <div v-if="loading" class="text-center py-4">
            <p class="text-gray-500 text-sm">Loading comments...</p>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, watch, onMounted } from "vue";
import { useComment } from "../../composables/useComment";
import type { Comment } from "../../types/comment";
import CommentItem from "./CommentItem.vue";

interface Props {
    postId: number;
    currentUserId?: number | null;
}

const props = defineProps<Props>();

const emit = defineEmits<{
    commentCreated: [];
    commentUpdated: [];
    commentDeleted: [];
}>();

const { getCommentsByPostId, loading } = useComment();
const comments = ref<Comment[]>([]);

const loadComments = async () => {
    try {
        const response = await getCommentsByPostId(props.postId);
        if (response.success && response.data?.comments) {
            // Organize comments: top-level comments with their replies
            const allComments = response.data.comments;
            const topLevel = allComments.filter((c) => !c.parent_comment_id);
            
            // Attach replies to their parents
            topLevel.forEach((comment) => {
                comment.replies = allComments.filter(
                    (c) => c.parent_comment_id === comment.id
                );
            });
            
            comments.value = topLevel;
        }
    } catch (err) {
        // Error handled by composable
    }
};

const handleReply = async (parentId: number, content: string) => {
    emit("commentCreated");
    // Reload comments after reply
    await loadComments();
};

const handleUpdate = async (commentId: number, content: string) => {
    emit("commentUpdated");
    // Reload comments after update
    await loadComments();
};

const handleDelete = async (commentId: number) => {
    emit("commentDeleted");
    // Reload comments after delete
    await loadComments();
};

watch(
    () => props.postId,
    () => {
        loadComments();
    }
);

onMounted(() => {
    loadComments();
});

// Expose loadComments for parent component
defineExpose({
    loadComments,
});
</script>

