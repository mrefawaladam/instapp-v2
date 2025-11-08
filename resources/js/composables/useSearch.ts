import { ref } from 'vue';
import axios from 'axios';
import type { SearchResponse } from '../types/search';

const loading = ref(false);
const error = ref<string | null>(null);

export function useSearch() {
    /**
     * Search users and posts
     */
    const search = async (
        query: string,
        type: 'all' | 'users' | 'posts' = 'all',
        perPage: number = 15
    ): Promise<SearchResponse> => {
        loading.value = true;
        error.value = null;

        try {
            const response = await axios.get<SearchResponse>('/api/search', {
                params: {
                    q: query,
                    type,
                    per_page: perPage,
                },
            });
            return response.data;
        } catch (err: any) {
            const errorMessage = err.response?.data?.message || 'Failed to perform search';
            error.value = errorMessage;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    return {
        loading,
        error,
        search,
    };
}

