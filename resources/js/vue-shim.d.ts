declare module '*.vue' {
    import type { DefineComponent } from 'vue';
    const component: DefineComponent<any, any, any>;
    export default component;
}

import { AxiosInstance } from 'axios';

declare global {
    interface Window {
        axios: AxiosInstance;
    }
}

