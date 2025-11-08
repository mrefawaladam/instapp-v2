<template>
    <button
        :type="type"
        :disabled="disabled || loading"
        :class="buttonClasses"
        @click="$emit('click', $event)"
    >
        <span v-if="loading">{{ loadingText }}</span>
        <span v-else><slot /></span>
    </button>
</template>

<script setup lang="ts">
import { computed } from 'vue';

interface Props {
    type?: 'button' | 'submit' | 'reset';
    variant?: 'primary' | 'secondary' | 'outline';
    disabled?: boolean;
    loading?: boolean;
    loadingText?: string;
    fullWidth?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    type: 'button',
    variant: 'primary',
    disabled: false,
    loading: false,
    loadingText: 'Loading...',
    fullWidth: true,
});

defineEmits<{
    click: [event: MouseEvent];
}>();

const buttonClasses = computed(() => {
    const baseClasses = 'py-3 rounded-lg font-bold text-white uppercase transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed';
    const widthClass = props.fullWidth ? 'w-full' : '';
    
    const variantClasses = {
        primary: 'bg-gradient-to-r from-orange-500 to-pink-500 hover:from-orange-600 hover:to-pink-600',
        secondary: 'bg-gray-600 hover:bg-gray-700',
        outline: 'bg-transparent border-2 border-gray-300 text-gray-700 hover:bg-gray-50',
    };
    
    return `${baseClasses} ${widthClass} ${variantClasses[props.variant]}`;
});
</script>

