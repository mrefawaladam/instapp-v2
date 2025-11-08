import axios, { AxiosError } from 'axios';
import { router } from '@inertiajs/vue3';

// Configure axios defaults
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
axios.defaults.headers.common['Accept'] = 'application/json';
axios.defaults.withCredentials = true;

// Add CSRF token to requests
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (csrfToken) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
}

// Response interceptor
axios.interceptors.response.use(
    (response) => response,
    (error: AxiosError) => {
        if (error.response?.status === 401) {
            // Unauthorized - redirect to login
            router.visit('/login');
        }
        return Promise.reject(error);
    }
);

export function useApi() {
    const get = async <T>(url: string, config?: any) => {
        try {
            const response = await axios.get<T>(url, config);
            return response.data;
        } catch (error) {
            throw error;
        }
    };

    const post = async <T>(url: string, data?: any, config?: any) => {
        try {
            const response = await axios.post<T>(url, data, config);
            return response.data;
        } catch (error) {
            throw error;
        }
    };

    const put = async <T>(url: string, data?: any, config?: any) => {
        try {
            const response = await axios.put<T>(url, data, config);
            return response.data;
        } catch (error) {
            throw error;
        }
    };

    const del = async <T>(url: string, config?: any) => {
        try {
            const response = await axios.delete<T>(url, config);
            return response.data;
        } catch (error) {
            throw error;
        }
    };

    return {
        get,
        post,
        put,
        delete: del,
    };
}

