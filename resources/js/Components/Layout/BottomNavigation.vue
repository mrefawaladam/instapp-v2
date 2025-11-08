<template>
    <div
        class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-20"
    >
        <div class="flex justify-around items-center py-2 px-4">
            <!-- Home -->
            <Link
                href="/"
                :class="[
                    'flex flex-col items-center gap-1 py-2',
                    isActive('/') ? 'text-orange-500' : 'text-gray-600',
                ]"
            >
                <svg
                    class="w-6 h-6"
                    :class="isActive('/') ? 'text-orange-500' : 'text-gray-600'"
                    fill="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z" />
                </svg>
                <span
                    class="text-xs"
                    :class="isActive('/') ? 'text-orange-500' : 'text-gray-600'"
                >
                    Home
                </span>
            </Link>

            <!-- Search -->
            <Link
                href="/search"
                :class="[
                    'flex flex-col items-center gap-1 py-2',
                    isActive('/search') ? 'text-orange-500' : 'text-gray-600',
                ]"
            >
                <svg
                    class="w-6 h-6"
                    :class="
                        isActive('/search')
                            ? 'text-orange-500'
                            : 'text-gray-600'
                    "
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                    />
                </svg>
                <span
                    class="text-xs"
                    :class="
                        isActive('/search')
                            ? 'text-orange-500'
                            : 'text-gray-600'
                    "
                >
                    Search
                </span>
            </Link>

            <!-- New Post -->
            <Link
                href="/posts/create"
                :class="[
                    'flex flex-col items-center gap-1 py-2',
                    isActive('/posts/create')
                        ? 'text-orange-500'
                        : 'text-gray-600',
                ]"
            >
                <svg
                    class="w-6 h-6"
                    :class="
                        isActive('/posts/create')
                            ? 'text-orange-500'
                            : 'text-gray-600'
                    "
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 4v16m8-8H4"
                    />
                </svg>
                <span
                    class="text-xs"
                    :class="
                        isActive('/posts/create')
                            ? 'text-orange-500'
                            : 'text-gray-600'
                    "
                >
                    New Post
                </span>
            </Link>

            <!-- Activity -->
            <Link
                href="/activity"
                :class="[
                    'flex flex-col items-center gap-1 py-2',
                    isActive('/activity') ? 'text-orange-500' : 'text-gray-600',
                ]"
            >
                <svg
                    class="w-6 h-6"
                    :class="
                        isActive('/activity')
                            ? 'text-orange-500'
                            : 'text-gray-600'
                    "
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                    />
                </svg>
                <span
                    class="text-xs"
                    :class="
                        isActive('/activity')
                            ? 'text-orange-500'
                            : 'text-gray-600'
                    "
                >
                    Activity
                </span>
            </Link>

            <!-- Profile -->
            <Link
                href="/profile"
                :class="[
                    'flex flex-col items-center gap-1 py-2',
                    isActive('/profile') ? 'text-orange-500' : 'text-gray-600',
                ]"
            >
                <svg
                    class="w-6 h-6"
                    :class="
                        isActive('/profile')
                            ? 'text-orange-500'
                            : 'text-gray-600'
                    "
                    fill="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"
                    />
                </svg>
                <span
                    class="text-xs"
                    :class="
                        isActive('/profile')
                            ? 'text-orange-500'
                            : 'text-gray-600'
                    "
                >
                    Profile
                </span>
            </Link>
        </div>
    </div>
</template>

<script setup lang="ts">
import { computed } from "vue";
import { Link, usePage } from "@inertiajs/vue3";

const page = usePage();

// Check if current route matches the href
const isActive = (href: string): boolean => {
    const currentUrl = page.url;

    // Exact match for home
    if (href === "/") {
        return currentUrl === "/" || currentUrl === "";
    }

    // Check if current URL starts with the href
    return currentUrl.startsWith(href);
};
</script>
