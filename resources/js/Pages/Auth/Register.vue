<template>
    <div class="min-h-screen bg-gray-100 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-lg w-full max-w-md p-8">
            <!-- Logo -->
            <div class="flex justify-center mb-6">
                <div class="flex items-center gap-3">
                    <img 
                        src="/assets/logo/logoinstapp.png" 
                        alt="InstaApp Logo" 
                        class="w-12 h-12"
                    />
                    <h1 class="text-3xl font-bold text-gray-900">InstaApp</h1>
                </div>
            </div>

            <!-- Title -->
            <h2 class="text-center text-gray-900 text-lg mb-8">Create your account</h2>

            <!-- Error Message -->
            <div 
                v-if="error" 
                class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm"
            >
                {{ error }}
            </div>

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
                <div>
                    <input
                        v-model="form.username"
                        type="text"
                        placeholder="Username"
                        required
                        class="w-full px-4 py-3 border-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 transition-colors"
                        :class="{
                            'border-orange-500': focusedField === 'username',
                            'border-gray-300': focusedField !== 'username'
                        }"
                        @focus="focusedField = 'username'"
                        @blur="focusedField = ''"
                    />
                </div>

                <!-- Email -->
                <div>
                    <input
                        v-model="form.email"
                        type="email"
                        placeholder="Email"
                        required
                        class="w-full px-4 py-3 border-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 transition-colors"
                        :class="{
                            'border-orange-500': focusedField === 'email',
                            'border-gray-300': focusedField !== 'email'
                        }"
                        @focus="focusedField = 'email'"
                        @blur="focusedField = ''"
                    />
                </div>

                <!-- Password -->
                <div>
                    <input
                        v-model="form.password"
                        type="password"
                        placeholder="Password"
                        required
                        class="w-full px-4 py-3 border-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition-colors"
                        :class="{
                            'border-purple-500': focusedField === 'password',
                            'border-gray-300': focusedField !== 'password'
                        }"
                        @focus="focusedField = 'password'"
                        @blur="focusedField = ''"
                    />
                </div>

                <!-- Password Confirmation -->
                <div>
                    <input
                        v-model="form.password_confirmation"
                        type="password"
                        placeholder="Confirm Password"
                        required
                        class="w-full px-4 py-3 border-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition-colors"
                        :class="{
                            'border-purple-500': focusedField === 'password_confirmation',
                            'border-gray-300': focusedField !== 'password_confirmation'
                        }"
                        @focus="focusedField = 'password_confirmation'"
                        @blur="focusedField = ''"
                    />
                </div>

                <!-- Register Button -->
                <button
                    type="submit"
                    :disabled="loading"
                    class="w-full py-3 rounded-lg font-bold text-white uppercase bg-gradient-to-r from-orange-500 to-pink-500 hover:from-orange-600 hover:to-pink-600 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span v-if="loading">Creating account...</span>
                    <span v-else>REGISTER</span>
                </button>
            </form>

            <!-- Login Link -->
            <div class="mt-6 text-center text-sm">
                <span class="text-gray-500">Already have an account? </span>
                <Link href="/login" class="text-orange-600 font-medium hover:text-orange-700">
                    Log In
                </Link>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { useAuth } from '@/composables/useAuth';
import type { RegisterData } from '@/types/auth';
import axios from 'axios';

defineOptions({
    layout: null,
});

const { register, loading, error } = useAuth();

const focusedField = ref<string>('');
const validationErrors = ref<Record<string, string[]>>({});

const form = reactive<RegisterData>({
    username: '',
    email: '',
    password: '',
    password_confirmation: '',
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

