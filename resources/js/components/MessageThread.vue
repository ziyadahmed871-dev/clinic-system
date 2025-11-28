<template>
    <div class="flex h-full flex-col rounded-lg bg-white shadow">
        <!-- Messages container -->
        <div
            class="flex-1 space-y-4 overflow-y-auto p-4"
            ref="messagesContainer"
        >
            <div
                v-if="messages.length === 0"
                class="flex h-full items-center justify-center text-gray-500"
            >
                <p>No messages yet. Start a conversation!</p>
            </div>

            <div
                v-for="message in messages"
                :key="message.id"
                :class="[
                    'flex gap-3',
                    isCurrentUserMessage(message)
                        ? 'justify-end'
                        : 'justify-start',
                ]"
            >
                <div
                    :class="[
                        'max-w-xs rounded-lg px-4 py-2 lg:max-w-md',
                        isCurrentUserMessage(message)
                            ? 'rounded-br-none bg-blue-600 text-white'
                            : 'rounded-bl-none bg-gray-100 text-gray-900',
                    ]"
                >
                    <p class="text-sm">{{ message.message }}</p>
                    <p
                        :class="[
                            'mt-1 text-xs',
                            isCurrentUserMessage(message)
                                ? 'text-blue-100'
                                : 'text-gray-500',
                        ]"
                    >
                        {{ formatTime(message.created_at) }}
                        <span
                            v-if="
                                !isCurrentUserMessage(message) &&
                                message.is_read
                            "
                            class="ml-2"
                            >✓✓</span
                        >
                        <span
                            v-else-if="!isCurrentUserMessage(message)"
                            class="ml-2"
                            >✓</span
                        >
                    </p>
                </div>
            </div>
        </div>

        <!-- Message input -->
        <div class="border-t border-gray-200 p-4">
            <form @submit.prevent="sendMessage" class="flex gap-2">
                <input
                    v-model="messageText"
                    type="text"
                    placeholder="Type your message..."
                    @keydown.enter.prevent="sendMessage"
                    class="flex-1 rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none disabled:cursor-not-allowed disabled:bg-gray-50"
                    :disabled="isSending"
                />
                <button
                    type="submit"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-white transition-colors hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
                    :disabled="!messageText.trim() || isSending"
                >
                    <SendIcon v-if="!isSending" class="h-5 w-5" />
                    <LoadingSpinner v-else />
                </button>
            </form>
        </div>
    </div>
</template>

<script setup lang="ts">
import { useAuth } from '@/composables/useAuth';
import { type Message } from '@/types';
import { PaperAirplaneIcon as SendIcon } from '@heroicons/vue/24/solid';
import { nextTick, ref, watch } from 'vue';
import LoadingSpinner from './LoadingSpinner.vue';

interface Props {
    messages: Message[];
    isSending?: boolean;
}

interface Emits {
    'send-message': [text: string];
}

const props = withDefaults(defineProps<Props>(), {
    isSending: false,
});

const emit = defineEmits<Emits>();
const auth = useAuth();

const messageText = ref('');
const messagesContainer = ref<HTMLElement>();

const isCurrentUserMessage = (message: Message): boolean => {
    const currentUser = auth.user.value;
    if (!currentUser) return false;
    return message.sender_id === currentUser.id;
};

const formatTime = (dateString: string): string => {
    const date = new Date(dateString);
    return date.toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit',
    });
};

const sendMessage = () => {
    if (!messageText.value.trim()) return;
    emit('send-message', messageText.value);
    messageText.value = '';
};

// Auto-scroll to bottom when messages change
watch(
    () => props.messages.length,
    async () => {
        await nextTick();
        if (messagesContainer.value) {
            messagesContainer.value.scrollTop =
                messagesContainer.value.scrollHeight;
        }
    },
    { immediate: true },
);
</script>
