<template>
    <AuthCard>
        <!-- Logo -->
        <Logo />

        <!-- Title -->
        <h2 class="text-center text-gray-900 text-lg mb-8">
            Login to continue
        </h2>

        <!-- Error Message -->
        <Alert v-if="error" :message="error" type="error" class="mb-4" />

        <!-- Form -->
        <form @submit.prevent="handleLogin" class="space-y-4">
            <!-- Username or Email -->
            <Input
                v-model="form.identifier"
                type="text"
                placeholder="Username or Email"
                required
                focus-color="orange"
                @focus="focusedField = 'identifier'"
                @blur="focusedField = ''"
            />

            <!-- Password -->
            <Input
                v-model="form.password"
                type="password"
                placeholder="Password"
                required
                focus-color="purple"
                @focus="focusedField = 'password'"
                @blur="focusedField = ''"
            />

            <!-- Login Button -->
            <Button
                type="submit"
                :loading="loading"
                loading-text="Logging in..."
            >
                LOG IN
            </Button>
        </form>

        <!-- Forgot Password -->
        <div class="mt-4 text-center">
            <a href="#" class="text-gray-500 text-sm hover:text-gray-700">
                Forgot Password?
            </a>
        </div>

        <!-- Sign Up Link -->
        <div class="mt-6 text-center text-sm">
            <span class="text-gray-500">Don't have an account? </span>
            <Link
                href="/register"
                class="text-orange-600 font-medium hover:text-orange-700"
            >
                Sign Up
            </Link>
        </div>
    </AuthCard>
</template>

<script setup lang="ts">
import { ref, reactive } from "vue";
import { Link, router } from "@inertiajs/vue3";
import { useAuth } from "../../composables/useAuth";
import type { LoginCredentials } from "../../types/auth";
import AuthCard from "../../Components/Auth/AuthCard.vue";
import Logo from "../../Components/Auth/Logo.vue";
import Input from "../../Components/UI/Input.vue";
import Button from "../../Components/UI/Button.vue";
import Alert from "../../Components/UI/Alert.vue";

defineOptions({
    layout: null,
});

const { login, loading, error } = useAuth();

const focusedField = ref<string>("");

const form = reactive<LoginCredentials>({
    identifier: "",
    password: "",
});

const handleLogin = async () => {
    const response = await login(form);

    if (response.success) {
        router.visit("/profile");
    }
};
</script>

<style scoped>
/* Additional custom styles if needed */
</style>
