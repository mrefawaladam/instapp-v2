import { ref } from 'vue';
import axios from 'axios';
import type { ProfileData, ProfileResponse } from '../types/profile';

const loading = ref(false);
const error = ref<string | null>(null);

export function useProfile() {
    /**
     * Update current user profile
     */
    const updateProfile = async (data: ProfileData): Promise<ProfileResponse> => {
        loading.value = true;
        error.value = null;

        try {
            const formData = new FormData();
            
            // Add text fields - always append even if empty string
            if (data.bio !== undefined && data.bio !== null) {
                formData.append('bio', data.bio);
            }
            if (data.display_name !== undefined && data.display_name !== null) {
                formData.append('display_name', data.display_name);
            }
            if (data.username !== undefined && data.username !== null) {
                formData.append('username', data.username);
            }
            if (data.avatar_url && !data.avatar) {
                formData.append('avatar_url', data.avatar_url);
            }
            
            // Add file if exists
            if (data.avatar instanceof File) {
                formData.append('avatar', data.avatar);
                console.log('Adding avatar file to FormData:', data.avatar.name, data.avatar.size);
            }

            // Debug: Log FormData contents
            console.log('FormData entries:');
            for (const [key, value] of formData.entries()) {
                if (value instanceof File) {
                    console.log(`  ${key}: File(${value.name}, ${value.size} bytes, ${value.type})`);
                } else {
                    console.log(`  ${key}: ${value}`);
                }
            }
            
            // Use POST request directly (required for file uploads)
            // Route is already configured as POST, no need for method spoofing
            const response = await axios.post<ProfileResponse>('/api/profile/', formData, {
                headers: {
                    'Accept': 'application/json',
                    // Don't set Content-Type - axios will set it automatically with boundary for FormData
                },
            });
            return response.data;
        } catch (err: any) {
            const errorMessage = err.response?.data?.message || 'Failed to update profile';
            error.value = errorMessage;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    /**
     * Get user profile by username
     */
    const getProfile = async (username: string): Promise<ProfileResponse> => {
        loading.value = true;
        error.value = null;

        try {
            const response = await axios.get<ProfileResponse>(`/api/profile/${username}`);
            return response.data;
        } catch (err: any) {
            const errorMessage = err.response?.data?.message || 'Failed to get profile';
            error.value = errorMessage;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    /**
     * Follow a user
     */
    const followUser = async (userId: number): Promise<{ success: boolean; message?: string }> => {
        loading.value = true;
        error.value = null;

        try {
            const response = await axios.post(`/api/profile/${userId}/follow`);
            return response.data;
        } catch (err: any) {
            const errorMessage = err.response?.data?.message || 'Failed to follow user';
            error.value = errorMessage;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    /**
     * Unfollow a user
     */
    const unfollowUser = async (userId: number): Promise<{ success: boolean; message?: string }> => {
        loading.value = true;
        error.value = null;

        try {
            const response = await axios.delete(`/api/profile/${userId}/follow`);
            return response.data;
        } catch (err: any) {
            const errorMessage = err.response?.data?.message || 'Failed to unfollow user';
            error.value = errorMessage;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    return {
        loading,
        error,
        updateProfile,
        getProfile,
        followUser,
        unfollowUser,
    };
}

