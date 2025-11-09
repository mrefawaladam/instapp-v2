import axios, { AxiosError, AxiosResponse } from "axios";
import { router } from "@inertiajs/vue3";

axios.defaults.headers.common["Accept"] = "application/json";

function updateCsrfToken(token: string) {
    let metaTag = document.querySelector('meta[name="csrf-token"]');
    if (!metaTag) {
        metaTag = document.createElement("meta");
        metaTag.setAttribute("name", "csrf-token");
        document.head.appendChild(metaTag);
    }
    metaTag.setAttribute("content", token);
}

axios.interceptors.response.use(
    (response: AxiosResponse) => {
        const newToken =
            response.headers["x-csrf-token"] ||
            response.headers["X-CSRF-TOKEN"];
        if (newToken) {
            updateCsrfToken(newToken);
        }
        return response;
    },
    (error: AxiosError) => {
        if (error.response?.status === 401) {
            router.visit("/login");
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
