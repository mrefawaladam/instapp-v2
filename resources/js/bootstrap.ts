import axios, { InternalAxiosRequestConfig, AxiosError } from 'axios';
window.axios = axios;

axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
axios.defaults.withCredentials = true;

// Get CSRF token from meta tag (always fresh from Laravel)
function getCsrfToken(): string | null {
    const metaTag = document.querySelector('meta[name="csrf-token"]');
    return metaTag?.getAttribute('content') || null;
}

// Update CSRF token in meta tag
function updateCsrfToken(token: string) {
    let metaTag = document.querySelector('meta[name="csrf-token"]');
    if (!metaTag) {
        metaTag = document.createElement('meta');
        metaTag.setAttribute('name', 'csrf-token');
        document.head.appendChild(metaTag);
    }
    metaTag.setAttribute('content', token);
}

// Request interceptor - set CSRF token for API requests
axios.interceptors.request.use(
    (config: InternalAxiosRequestConfig) => {
        if (config.url?.startsWith('/api/')) {
            const token = getCsrfToken();
            if (token) {
                config.headers['X-CSRF-TOKEN'] = token;
            }
        }
        return config;
    },
    (error) => {
        return Promise.reject(error);
    }
);

// Response interceptor - handle errors and update token
axios.interceptors.response.use(
    (response) => {
        // Check if Laravel sent a new CSRF token in response headers
        const newToken = response.headers['x-csrf-token'] || response.headers['X-CSRF-TOKEN'];
        if (newToken) {
            updateCsrfToken(newToken);
        }
        return response;
    },
    (error: AxiosError) => {
        if (error.response?.status === 401) {
            window.location.href = '/login';
        }
        return Promise.reject(error);
    }
);
