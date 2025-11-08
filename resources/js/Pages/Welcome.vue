<template>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full bg-white rounded-lg shadow-md p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">
                Welcome to Inertia + Vue + TypeScript
            </h1>
            <p class="text-gray-600 mb-6">
                Your Laravel application is now integrated with Inertia.js, Vue 3, and TypeScript!
            </p>
            <div class="space-y-2">
                <div class="flex items-center text-sm text-gray-500">
                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                    Inertia.js configured
                </div>
                <div class="flex items-center text-sm text-gray-500">
                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                    Vue 3 with TypeScript
                </div>
                <div class="flex items-center text-sm text-gray-500">
                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                    Vite build system
                </div>
                <div class="flex items-center text-sm text-gray-500">
                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                    Tailwind CSS integrated
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

defineOptions({
    layout: null,
});
</script>

<style scoped>
/* Component styles */
</style>

