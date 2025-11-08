import { ref } from 'vue';
import axios from 'axios';
import type { CreatePostData, UpdatePostData, PostResponse } from '../types/post';

const loading = ref(false);
const error = ref<string | null>(null);

export function usePost() {
    /**
     * Create a new post
     */
    const createPost = async (data: CreatePostData): Promise<PostResponse> => {
        loading.value = true;
        error.value = null;

        try {
            const formData = new FormData();

            // Add text fields
            if (data.caption !== undefined) formData.append('caption', data.caption || '');
            formData.append('visibility', data.visibility);
            if (data.location !== undefined) formData.append('location', data.location || '');

            // Add images
            data.images.forEach((image, index) => {
                formData.append(`images[${index}]`, image);
            });

            const response = await axios.post<PostResponse>('/api/posts/', formData);
            return response.data;
        } catch (err: any) {
            const errorMessage = err.response?.data?.message || 'Failed to create post';
            error.value = errorMessage;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    /**
     * Update a post
     */
    const updatePost = async (postId: number, data: UpdatePostData): Promise<PostResponse> => {
        loading.value = true;
        error.value = null;

        try {
            const formData = new FormData();

            // Add text fields
            if (data.caption !== undefined) formData.append('caption', data.caption || '');
            if (data.visibility !== undefined) formData.append('visibility', data.visibility);
            if (data.location !== undefined) formData.append('location', data.location || '');

            // Add images if provided
            if (data.images && data.images.length > 0) {
                data.images.forEach((image, index) => {
                    formData.append(`images[${index}]`, image);
                });
            }

            // Use POST directly (route is configured as POST)
            const response = await axios.post<PostResponse>(`/api/posts/${postId}`, formData);
            return response.data;
        } catch (err: any) {
            const errorMessage = err.response?.data?.message || 'Failed to update post';
            error.value = errorMessage;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    /**
     * Delete a post
     */
    const deletePost = async (postId: number): Promise<PostResponse> => {
        loading.value = true;
        error.value = null;

        try {
            const response = await axios.delete<PostResponse>(`/api/posts/${postId}`);
            return response.data;
        } catch (err: any) {
            const errorMessage = err.response?.data?.message || 'Failed to delete post';
            error.value = errorMessage;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    /**
     * Get feed
     */
    const getFeed = async (page: number = 1, perPage: number = 15): Promise<PostResponse> => {
        loading.value = true;
        error.value = null;

        try {
            const response = await axios.get<PostResponse>('/api/posts/feed', {
                params: { page, per_page: perPage },
            });
            return response.data;
        } catch (err: any) {
            const errorMessage = err.response?.data?.message || 'Failed to get feed';
            error.value = errorMessage;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    /**
     * Get posts by user ID
     */
    const getPostsByUserId = async (userId: number, page: number = 1, perPage: number = 15): Promise<PostResponse> => {
        loading.value = true;
        error.value = null;

        try {
            const response = await axios.get<PostResponse>(`/api/posts/user/${userId}`, {
                params: { page, per_page: perPage },
            });
            return response.data;
        } catch (err: any) {
            const errorMessage = err.response?.data?.message || 'Failed to get posts';
            error.value = errorMessage;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    /**
     * Get post by ID
     */
    const getPostById = async (postId: number): Promise<PostResponse> => {
        loading.value = true;
        error.value = null;

        try {
            const response = await axios.get<PostResponse>(`/api/posts/${postId}`);
            return response.data;
        } catch (err: any) {
            const errorMessage = err.response?.data?.message || 'Failed to get post';
            error.value = errorMessage;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    return {
        loading,
        error,
        createPost,
        updatePost,
        deletePost,
        getFeed,
        getPostsByUserId,
        getPostById,
    };
}

