<template>
    <div class="relative">
        <!-- Image Container -->
        <div
            class="relative overflow-hidden"
            @touchstart="handleTouchStart"
            @touchend="handleTouchEnd"
        >
            <div
                class="flex transition-transform duration-300 ease-in-out"
                :style="{ transform: `translateX(-${currentIndex * 100}%)` }"
            >
                <div
                    v-for="(media, index) in mediaList"
                    :key="media.id || index"
                    class="w-full flex-shrink-0 aspect-square"
                >
                    <img
                        :src="media.url"
                        :alt="`Post image ${index + 1}`"
                        class="w-full h-full object-cover"
                    />
                </div>
            </div>
        </div>

        <!-- Multiple Images Indicator -->
        <div
            v-if="mediaList.length > 1"
            class="absolute top-2 right-2 bg-black bg-opacity-50 text-white px-2 py-1 rounded text-xs"
        >
            {{ currentIndex + 1 }} / {{ mediaList.length }}
        </div>

        <!-- Navigation Arrows -->
        <button
            v-if="mediaList.length > 1 && currentIndex > 0"
            @click="previous"
            class="absolute left-2 top-1/2 -translate-y-1/2 bg-black bg-opacity-50 hover:bg-opacity-70 text-white rounded-full w-8 h-8 flex items-center justify-center transition-opacity"
        >
            <svg
                class="w-5 h-5"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 19l-7-7 7-7"
                />
            </svg>
        </button>

        <button
            v-if="mediaList.length > 1 && currentIndex < mediaList.length - 1"
            @click="next"
            class="absolute right-2 top-1/2 -translate-y-1/2 bg-black bg-opacity-50 hover:bg-opacity-70 text-white rounded-full w-8 h-8 flex items-center justify-center transition-opacity"
        >
            <svg
                class="w-5 h-5"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M9 5l7 7-7 7"
                />
            </svg>
        </button>

        <!-- Dots Indicator -->
        <div
            v-if="mediaList.length > 1"
            class="absolute bottom-2 left-1/2 -translate-x-1/2 flex gap-1.5"
        >
            <button
                v-for="(media, index) in mediaList"
                :key="media.id || index"
                @click="goTo(index)"
                :class="[
                    'w-1.5 h-1.5 rounded-full transition-all',
                    currentIndex === index
                        ? 'bg-white w-4'
                        : 'bg-white bg-opacity-50',
                ]"
            ></button>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, watch, onMounted, onUnmounted } from "vue";
import type { PostMedia } from "../../types/post";

interface Props {
    mediaList: PostMedia[];
}

const props = defineProps<Props>();

const currentIndex = ref(0);
const touchStartX = ref(0);
const touchEndX = ref(0);

const next = () => {
    if (currentIndex.value < props.mediaList.length - 1) {
        currentIndex.value++;
    }
};

const previous = () => {
    if (currentIndex.value > 0) {
        currentIndex.value--;
    }
};

const goTo = (index: number) => {
    if (index >= 0 && index < props.mediaList.length) {
        currentIndex.value = index;
    }
};

// Touch handlers for swipe
const handleTouchStart = (e: TouchEvent) => {
    touchStartX.value = e.touches[0].clientX;
};

const handleTouchEnd = (e: TouchEvent) => {
    touchEndX.value = e.changedTouches[0].clientX;
    handleSwipe();
};

const handleSwipe = () => {
    const swipeThreshold = 50;
    const diff = touchStartX.value - touchEndX.value;

    if (Math.abs(diff) > swipeThreshold) {
        if (diff > 0) {
            // Swipe left - next
            next();
        } else {
            // Swipe right - previous
            previous();
        }
    }
};

// Reset to first image when mediaList changes
watch(
    () => props.mediaList,
    () => {
        currentIndex.value = 0;
    }
);

onMounted(() => {
    // Add touch event listeners if needed
});

onUnmounted(() => {
    // Cleanup if needed
});
</script>

