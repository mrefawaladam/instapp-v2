<template>
    <div 
        v-if="message"
        :class="alertClasses"
    >
        <p class="text-sm">{{ message }}</p>
    </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';

interface Props {
    message?: string | null;
    type?: 'error' | 'success' | 'warning' | 'info';
}

const props = withDefaults(defineProps<Props>(), {
    type: 'error',
});

const alertClasses = computed(() => {
    const baseClasses = 'p-3 rounded-lg text-sm';
    
    const typeClasses = {
        error: 'bg-red-50 border border-red-200 text-red-700',
        success: 'bg-green-50 border border-green-200 text-green-700',
        warning: 'bg-yellow-50 border border-yellow-200 text-yellow-700',
        info: 'bg-blue-50 border border-blue-200 text-blue-700',
    };
    
    return `${baseClasses} ${typeClasses[props.type]}`;
});
</script>

