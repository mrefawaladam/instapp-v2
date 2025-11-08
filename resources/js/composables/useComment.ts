import { ref } from 'vue';
import axios from 'axios';
import type { CreateCommentData, UpdateCommentData, CommentResponse } from '../types/comment';

const loading = ref(false);
const error = ref<string | null>(null);

export function useComment() {
    /**
     * Get comments for a post
     */
    const getCommentsByPostId = async (postId: number): Promise<CommentResponse> => {
        loading.value = true;
        error.value = null;

        try {
            const response = await axios.get<CommentResponse>(`/api/comments/posts/${postId}`);
            return response.data;
        } catch (err: any) {
            const errorMessage = err.response?.data?.message || 'Failed to get comments';
            error.value = errorMessage;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    /**
     * Create a new comment
     */
    const createComment = async (postId: number, data: CreateCommentData): Promise<CommentResponse> => {
        loading.value = true;
        error.value = null;

        try {
            const response = await axios.post<CommentResponse>(`/api/comments/posts/${postId}`, data);
            return response.data;
        } catch (err: any) {
            const errorMessage = err.response?.data?.message || 'Failed to create comment';
            error.value = errorMessage;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    /**
     * Update a comment
     */
    const updateComment = async (commentId: number, data: UpdateCommentData): Promise<CommentResponse> => {
        loading.value = true;
        error.value = null;

        try {
            const response = await axios.post<CommentResponse>(`/api/comments/${commentId}`, data);
            return response.data;
        } catch (err: any) {
            const errorMessage = err.response?.data?.message || 'Failed to update comment';
            error.value = errorMessage;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    /**
     * Delete a comment
     */
    const deleteComment = async (commentId: number): Promise<CommentResponse> => {
        loading.value = true;
        error.value = null;

        try {
            const response = await axios.delete<CommentResponse>(`/api/comments/${commentId}`);
            return response.data;
        } catch (err: any) {
            const errorMessage = err.response?.data?.message || 'Failed to delete comment';
            error.value = errorMessage;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    return {
        loading,
        error,
        getCommentsByPostId,
        createComment,
        updateComment,
        deleteComment,
    };
}

