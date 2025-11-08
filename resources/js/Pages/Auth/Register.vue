<template>
    <AuthCard>
        <!-- Logo -->
        <Logo />

        <!-- Title -->
        <h2 class="text-center text-gray-900 text-lg mb-8">
            Create your account
        </h2>

        <!-- Error Message -->
        <Alert v-if="error" :message="error" type="error" class="mb-4" />

        <!-- Validation Errors -->
        <div
            v-if="validationErrors && Object.keys(validationErrors).length > 0"
            class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg"
        >
            <ul class="text-red-700 text-sm space-y-1">
                <li v-for="(errors, field) in validationErrors" :key="field">
                    <strong>{{ field }}:</strong> {{ errors[0] }}
                </li>
            </ul>
        </div>

        <!-- Form -->
        <form @submit.prevent="handleRegister" class="space-y-4">
            <!-- Username -->
            <Input
                v-model="form.username"
                type="text"
                placeholder="Username"
                required
                focus-color="orange"
                :error="validationErrors?.username?.[0]"
                @focus="focusedField = 'username'"
                @blur="focusedField = ''"
            />

            <!-- Email -->
            <Input
                v-model="form.email"
                type="email"
                placeholder="Email"
                required
                focus-color="orange"
                :error="validationErrors?.email?.[0]"
                @focus="focusedField = 'email'"
                @blur="focusedField = ''"
            />

            <!-- Password -->
            <Input
                v-model="form.password"
                type="password"
                placeholder="Password"
                required
                focus-color="purple"
                :error="validationErrors?.password?.[0]"
                @focus="focusedField = 'password'"
                @blur="focusedField = ''"
            />

            <!-- Password Confirmation -->
            <Input
                v-model="form.password_confirmation"
                type="password"
                placeholder="Confirm Password"
                required
                focus-color="purple"
                :error="validationErrors?.password_confirmation?.[0]"
                @focus="focusedField = 'password_confirmation'"
                @blur="focusedField = ''"
            />

            <!-- Register Button -->
            <Button
                type="submit"
                :loading="loading"
                loading-text="Creating account..."
            >
                REGISTER
            </Button>
        </form>

        <!-- Login Link -->
        <div class="mt-6 text-center text-sm">
            <span class="text-gray-500">Already have an account? </span>
            <Link
                href="/login"
                class="text-orange-600 font-medium hover:text-orange-700"
            >
                Log In
            </Link> 
        </div>
    </AuthCard>
</template>

<script setup lang="ts">
import { ref, reactive } from "vue";
import { Link } from "@inertiajs/vue3";
import { useAuth } from "../../composables/useAuth";
import type { RegisterData } from "../../types/auth";
import AuthCard from "../../Components/Auth/AuthCard.vue";
import Logo from "../../Components/Auth/Logo.vue";
import Input from "../../Components/UI/Input.vue";
import Button from "../../Components/UI/Button.vue";
import Alert from "../../Components/UI/Alert.vue";

defineOptions({
    layout: null,
});

const { register, loading, error } = useAuth();

const focusedField = ref<string>("");
const validationErrors = ref<Record<string, string[]>>({});

const form = reactive<RegisterData>({
    username: "",
    email: "",
    password: "",
    password_confirmation: "",
});

const handleRegister = async () => {
    validationErrors.value = {};
    error.value = null;

    try {
        await register(form);
    } catch (err: any) {
        if (err.response?.data?.errors) {
            validationErrors.value = err.response.data.errors;
        }
    }
};
</script>

<style scoped>
/* Additional custom styles if needed */
</style>
