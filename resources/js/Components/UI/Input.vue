<template>
    <div>
        <input
            :id="id"
            :type="type"
            :value="modelValue"
            :placeholder="placeholder"
            :required="required"
            :disabled="disabled"
            :class="inputClasses"
            @input="
                $emit(
                    'update:modelValue',
                    ($event.target as HTMLInputElement).value
                )
            "
            @focus="$emit('focus', $event)"
            @blur="$emit('blur', $event)"
        />
        <p v-if="error" class="mt-1 text-sm text-red-600">{{ error }}</p>
    </div>
</template>

<script setup lang="ts">
import { computed } from "vue";

interface Props {
    modelValue: string;
    type?: string;
    placeholder?: string;
    required?: boolean;
    disabled?: boolean;
    id?: string;
    error?: string;
    focusColor?: "orange" | "purple";
}

const props = withDefaults(defineProps<Props>(), {
    type: "text",
    required: false,
    disabled: false,
    focusColor: "orange",
});

defineEmits<{
    "update:modelValue": [value: string];
    focus: [event: FocusEvent];
    blur: [event: FocusEvent];
}>();

const inputClasses = computed(() => {
    const baseClasses =
        "w-full px-4 py-3 border-2 rounded-lg focus:outline-none focus:ring-2 transition-colors";
    const focusColorClass =
        props.focusColor === "orange"
            ? "focus:ring-orange-500"
            : "focus:ring-purple-500";
    const defaultBorder = "border-gray-300";

    return `${baseClasses} ${focusColorClass} ${defaultBorder}`;
});
</script>
