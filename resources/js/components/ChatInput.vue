<template>
    <form @submit.prevent="send" class="flex gap-2">
        <input
            v-model="message"
            type="text"
            placeholder="Type your message..."
            @keydown.enter.prevent="send"
            :disabled="disabled"
            class="flex-1 rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none disabled:cursor-not-allowed disabled:bg-gray-50"
        />
        <button
            type="submit"
            :disabled="disabled || !message.trim()"
            class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
        >
            Send
        </button>
    </form>
</template>

<script setup lang="ts">
import { ref } from 'vue';

withDefaults(
    defineProps<{
        disabled?: boolean;
    }>(),
    {
        disabled: false,
    },
);

const emit = defineEmits<{
    send: [message: string];
}>();

const message = ref('');

const send = () => {
    if (!message.value.trim()) return;
    emit('send', message.value);
    message.value = '';
};
</script>
