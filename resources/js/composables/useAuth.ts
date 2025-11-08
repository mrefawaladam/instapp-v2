import { ref, computed } from 'vue';
import axios from 'axios';
import { router } from '@inertiajs/vue3';
import type { User, LoginCredentials, RegisterData, AuthResponse } from '../types/auth';

const user = ref<User | null>(null);
const loading = ref(false);
const error = ref<string | null>(null);

export function useAuth() {
    const isAuthenticated = computed(() => user.value !== null);

    const login = async (credentials: LoginCredentials): Promise<AuthResponse> => {
        loading.value = true;
        error.value = null;

        try {
            const response = await axios.post<AuthResponse>('/api/auth/login', credentials);
            
            if (response.data.success && response.data.data) {
                user.value = response.data.data.user;
                router.visit('/profile');
            }

            return response.data;
        } catch (err: any) {
            const errorMessage = err.response?.data?.message || 'Login failed';
            error.value = errorMessage;
            
            return {
                success: false,
                message: errorMessage,
                error: err.response?.data?.error,
            };
        } finally {
            loading.value = false;
        }
    };

    const register = async (data: RegisterData): Promise<AuthResponse> => {
        loading.value = true;
        error.value = null;

        try {
            const response = await axios.post<AuthResponse>('/api/auth/register', data);
            
            if (response.data.success && response.data.data) {
                user.value = response.data.data.user;
                router.visit('/profile');
            }

            return response.data;
        } catch (err: any) {
            const errorMessage = err.response?.data?.message || 'Registration failed';
            error.value = errorMessage;
            
            // Return error response that can be handled by component
            throw err;
        } finally {
            loading.value = false;
        }
    };

    const logout = async (): Promise<void> => {
        loading.value = true;
        error.value = null;

        try {
            await axios.post('/api/auth/logout');
            user.value = null;
            router.visit('/login');
        } catch (err: any) {
            error.value = err.response?.data?.message || 'Logout failed';
        } finally {
            loading.value = false;
        }
    };

    const fetchUser = async (): Promise<void> => {
        try {
            const response = await axios.get<AuthResponse>('/api/auth/me');
            if (response.data.success && response.data.data) {
                user.value = response.data.data.user;
            }
        } catch (err) {
            user.value = null;
        }
    };

    const setUser = (userData: User | null) => {
        user.value = userData;
    };

    const clearError = () => {
        error.value = null;
    };

    return {
        user: computed(() => user.value),
        isAuthenticated,
        loading: computed(() => loading.value),
        error: computed(() => error.value),
        login,
        register,
        logout,
        fetchUser,
        setUser,
        clearError,
    };
}

