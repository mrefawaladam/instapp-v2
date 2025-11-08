import { ref } from 'vue';
import axios from 'axios';
import type { LikeResponse } from '../types/like';

const loading = ref(false);
const error = ref<string | null>(null);

export function useLike() {
    /**
     * Toggle like on a post
     */
    const toggleLike = async (postId: number): Promise<LikeResponse> => {
        loading.value = true;
        error.value = null;

        try {
            const response = await axios.post<LikeResponse>(`/api/likes/posts/${postId}`);
            return response.data;
        } catch (err: any) {
            const errorMessage = err.response?.data?.message || 'Failed to toggle like';
            error.value = errorMessage;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    /**
     * Get likes count for a post
     */
    const getLikesCount = async (postId: number): Promise<LikeResponse> => {
        loading.value = true;
        error.value = null;

        try {
            const response = await axios.get<LikeResponse>(`/api/likes/posts/${postId}`);
            return response.data;
        } catch (err: any) {
            const errorMessage = err.response?.data?.message || 'Failed to get likes count';
            error.value = errorMessage;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    return {
        loading,
        error,
        toggleLike,
        getLikesCount,
    };
}

