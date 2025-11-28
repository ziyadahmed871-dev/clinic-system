<template>
    <div
        class="h-12 w-12 animate-spin rounded-full border-b-2 border-blue-500"
    ></div>
</template>

<script setup lang="ts">
// LoadingSpinner component - purely CSS-based animated loading indicator
</script>

<style scoped>
/* Loading spinner animation */
@keyframes spin {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}

.animate-spin {
    animation: spin 1s linear infinite;
}
</style>
