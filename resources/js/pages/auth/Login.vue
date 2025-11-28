<template>
    <AuthSimpleLayout
        title="Login"
        description="Sign in to your clinic account"
    >
        <div class="space-y-4">
            <!-- Role Selection -->
            <div class="grid grid-cols-2 gap-3">
                <button
                    @click="role = 'doctor'"
                    :class="[
                        'rounded-lg border-2 px-4 py-3 font-medium transition-all',
                        role === 'doctor'
                            ? 'border-blue-600 bg-blue-50 text-blue-600'
                            : 'border-gray-300 bg-white text-gray-600 hover:border-gray-400',
                    ]"
                >
                    👨‍⚕️ Doctor
                </button>
                <button
                    @click="role = 'patient'"
                    :class="[
                        'rounded-lg border-2 px-4 py-3 font-medium transition-all',
                        role === 'patient'
                            ? 'border-blue-600 bg-blue-50 text-blue-600'
                            : 'border-gray-300 bg-white text-gray-600 hover:border-gray-400',
                    ]"
                >
                    🧑‍🤝‍🧑 Patient
                </button>
            </div>

            <!-- Login Form -->
            <form @submit.prevent="handleLogin" class="space-y-4">
                <FormError :errors="loginForm.errors" />

                <div>
                    <label
                        for="email"
                        class="mb-1 block text-sm font-medium text-gray-700"
                    >
                        Email Address
                    </label>
                    <input
                        id="email"
                        v-model="loginForm.email"
                        type="email"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-transparent focus:ring-2 focus:ring-blue-500"
                        placeholder="you@example.com"
                    />
                    <p
                        v-if="loginForm.errors.email"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ loginForm.errors.email }}
                    </p>
                </div>

                <div>
                    <label
                        for="password"
                        class="mb-1 block text-sm font-medium text-gray-700"
                    >
                        Password
                    </label>
                    <input
                        id="password"
                        v-model="loginForm.password"
                        type="password"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-transparent focus:ring-2 focus:ring-blue-500"
                        placeholder="••••••••"
                    />
                    <p
                        v-if="loginForm.errors.password"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ loginForm.errors.password }}
                    </p>
                </div>

                <div class="flex items-center">
                    <input
                        id="remember"
                        v-model="loginForm.remember"
                        type="checkbox"
                        class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    />
                    <label
                        for="remember"
                        class="ml-2 block text-sm text-gray-900"
                    >
                        Remember me
                    </label>
                </div>

                <button
                    type="submit"
                    :disabled="loginForm.processing"
                    class="w-full rounded-lg bg-blue-600 px-4 py-2 font-medium text-white transition-colors hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    {{ loginForm.processing ? 'Signing in...' : 'Sign In' }}
                </button>
            </form>

            <div class="mt-6 text-center text-sm text-gray-600">
                Don't have an account?
                <Link
                    href="/register"
                    class="font-medium text-blue-600 hover:text-blue-700"
                >
                    Sign up
                </Link>
            </div>
        </div>
    </AuthSimpleLayout>
</template>

<script setup lang="ts">
import FormError from '@/components/FormError.vue';
import AuthSimpleLayout from '@/layouts/auth/AuthSimpleLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps<{
    status?: string;
}>();

const role = ref<'doctor' | 'patient'>('doctor');

const loginForm = useForm({
    email: '',
    password: '',
    remember: false,
});

const handleLogin = () => {
    const endpoint =
        role.value === 'doctor' ? '/login/doctor' : '/login/patient';
    loginForm.post(endpoint, {
        onSuccess: () => {
            window.location.href =
                role.value === 'doctor'
                    ? '/doctor/dashboard'
                    : '/patient/dashboard';
        },
        onError: () => {
            // Errors are automatically shown
        },
    });
};
</script>
