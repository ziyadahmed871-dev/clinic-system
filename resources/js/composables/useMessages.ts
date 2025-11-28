/**
 * Messages Composable
 * Handles message sending, conversation history retrieval, and read receipt marking
 */

import { type CreateMessageRequest, type Message } from '@/types';
import { computed, ref } from 'vue';
import { useApi } from './useApi';

interface MessagesState {
    messages: Message[];
    conversationMessages: Message[];
    currentThread: Message[] | null;
    isLoading: boolean;
    error: string | null;
    currentPage: number;
    totalPages: number;
    perPage: number;
}

const state = ref<MessagesState>({
    messages: [],
    conversationMessages: [],
    currentThread: null,
    isLoading: false,
    error: null,
    currentPage: 1,
    totalPages: 1,
    perPage: 50,
});

/**
 * Get conversation/message thread for an appointment
 */
async function getThread(
    appointmentId: number,
    page: number = 1,
    perPage: number = 50,
) {
    const api = useApi();
    state.value.isLoading = true;
    state.value.error = null;

    try {
        const response = await api.getPaginated<Message>(
            `/appointments/${appointmentId}/messages`,
            page,
            perPage,
        );

        state.value.conversationMessages = response.data || [];
        state.value.currentThread = response.data || [];
        state.value.currentPage = response.meta?.current_page || 1;
        state.value.totalPages = response.meta?.last_page || 1;
        state.value.perPage = perPage;

        return state.value.conversationMessages;
    } catch (err: any) {
        state.value.error = err.message || 'Failed to load conversation';
    } finally {
        state.value.isLoading = false;
    }
}

/**
 * Send message in an appointment thread
 */
async function send(appointmentId: number, messageText: string) {
    const api = useApi();
    state.value.isLoading = true;
    state.value.error = null;

    try {
        const data: CreateMessageRequest = {
            appointment_id: appointmentId,
            message: messageText,
        };

        const message = await api.create<Message>(
            `/appointments/${appointmentId}/messages`,
            data,
        );

        // Add to conversation messages
        state.value.conversationMessages.push(message);
        if (state.value.currentThread) {
            state.value.currentThread.push(message);
        }

        return message;
    } catch (err: any) {
        state.value.error = err.message || 'Failed to send message';
        throw err;
    } finally {
        state.value.isLoading = false;
    }
}

/**
 * Mark message as read
 */
async function markRead(messageId: number) {
    const api = useApi();
    state.value.error = null;

    try {
        const message = await api.patch<Message>(`/messages/${messageId}`, {
            is_read: true,
        });

        // Update in conversation messages
        const index = state.value.conversationMessages.findIndex(
            (m) => m.id === messageId,
        );
        if (index >= 0) {
            state.value.conversationMessages[index] = message;
        }

        // Update in current thread
        if (state.value.currentThread) {
            const threadIndex = state.value.currentThread.findIndex(
                (m) => m.id === messageId,
            );
            if (threadIndex >= 0) {
                state.value.currentThread[threadIndex] = message;
            }
        }

        return message;
    } catch (err: any) {
        state.value.error = err.message || 'Failed to mark message as read';
        throw err;
    }
}

/**
 * Mark all messages in thread as read
 */
async function markThreadRead(appointmentId: number) {
    const api = useApi();
    state.value.error = null;

    try {
        // Mark all unread messages in the thread
        const unreadMessages = state.value.conversationMessages.filter(
            (m) => !m.is_read,
        );

        await Promise.all(unreadMessages.map((m) => markRead(m.id)));

        return true;
    } catch (err: any) {
        state.value.error = err.message || 'Failed to mark thread as read';
        throw err;
    }
}

/**
 * Get all unread messages count for current user
 */
async function getUnreadCount(): Promise<number> {
    const api = useApi();

    try {
        const response = await api.get<{ count: number }>(
            '/messages/unread-count',
        );
        return response.count || 0;
    } catch (err: any) {
        console.error('Failed to get unread count:', err);
        return 0;
    }
}

/**
 * Clear error state
 */
function clearError() {
    state.value.error = null;
}

/**
 * Clear conversation thread
 */
function clearThread() {
    state.value.currentThread = null;
    state.value.conversationMessages = [];
}

/**
 * Use Messages Composable
 */
export function useMessages() {
    return {
        // State
        messages: computed(() => state.value.messages),
        conversationMessages: computed(() => state.value.conversationMessages),
        currentThread: computed(() => state.value.currentThread),
        isLoading: computed(() => state.value.isLoading),
        error: computed(() => state.value.error),
        currentPage: computed(() => state.value.currentPage),
        totalPages: computed(() => state.value.totalPages),
        perPage: computed(() => state.value.perPage),

        // Methods
        getThread,
        send,
        markRead,
        markThreadRead,
        getUnreadCount,
        clearError,
        clearThread,

        // Direct state access
        state,
    };
}
