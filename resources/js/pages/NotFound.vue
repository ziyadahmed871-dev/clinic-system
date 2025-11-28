<template>
    <div class="flex h-screen items-center justify-center bg-gray-100">
        <div class="text-center">
            <div class="mb-4 text-6xl font-bold text-gray-900">404</div>
            <h1 class="mb-2 text-3xl font-bold text-gray-900">
                Page Not Found
            </h1>
            <p class="mb-6 text-gray-600">
                The page you're looking for doesn't exist or has been moved.
            </p>
            <Link
                href="/dashboard"
                class="inline-block rounded-lg bg-blue-600 px-6 py-3 text-white hover:bg-blue-700"
            >
                Go Back Home
            </Link>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
</script>
