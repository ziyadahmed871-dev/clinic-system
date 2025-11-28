<template>
    <div
        :class="[
            'max-w-xs rounded-lg px-4 py-2 lg:max-w-md',
            isOwn
                ? 'rounded-br-none bg-blue-600 text-white'
                : 'rounded-bl-none bg-gray-100 text-gray-900',
        ]"
    >
        <p class="text-sm">{{ message }}</p>
        <p :class="['mt-1 text-xs', isOwn ? 'text-blue-100' : 'text-gray-500']">
            {{ formatTime(timestamp) }}
            <span v-if="isRead" class="ml-2">✓✓</span>
        </p>
    </div>
</template>

<script setup lang="ts">
defineProps<{
    message: string;
    timestamp: string;
    isOwn?: boolean;
    isRead?: boolean;
}>();

const formatTime = (date: string) => {
    return new Date(date).toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>
