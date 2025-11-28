<script setup lang="ts">
defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="flex min-h-screen items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100 px-4 py-12"
    >
        <div class="w-full max-w-md">
            <!-- Logo/Header -->
            <div class="mb-8 text-center">
                <h1 class="text-4xl font-bold text-gray-900">Clinic</h1>
                <p class="mt-2 text-gray-600">Healthcare Management System</p>
            </div>

            <!-- Main content card -->
            <div class="rounded-lg bg-white p-8 shadow-xl">
                <div v-if="title" class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">
                        {{ title }}
                    </h2>
                    <p v-if="description" class="mt-2 text-gray-600">
                        {{ description }}
                    </p>
                </div>
                <slot />
            </div>

            <!-- Footer -->
            <div class="mt-6 text-center text-sm text-gray-600">
                <p>
                    © {{ new Date().getFullYear() }} Clinic Management. All
                    rights reserved.
                </p>
            </div>
        </div>
    </div>
</template>
