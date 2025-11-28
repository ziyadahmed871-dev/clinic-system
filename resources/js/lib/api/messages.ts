/**
 * Messages API Service
 * Handles messaging between doctors and patients within appointment threads
 */

import { useApi } from '@/composables/useApi';
import {
    type CreateMessageRequest,
    type Message,
    type PaginatedResponse,
} from '@/types';

const api = useApi();

/**
 * Get conversation/message thread for an appointment
 */
export async function getAppointmentMessages(
    appointmentId: number,
    page: number = 1,
    perPage: number = 50,
): Promise<PaginatedResponse<Message>> {
    const response = await api.getPaginated<Message>(
        `/appointments/${appointmentId}/messages`,
        page,
        perPage,
    );
    return response;
}

/**
 * Get all conversations for current user
 */
export async function getMyConversations(
    page: number = 1,
    perPage: number = 15,
): Promise<PaginatedResponse<{ appointmentId: number; lastMessage: Message }>> {
    const response = await api.getPaginated<any>(
        '/my-conversations',
        page,
        perPage,
    );
    return response;
}

/**
 * Send message in an appointment thread
 */
export async function sendMessage(
    appointmentId: number,
    messageText: string,
): Promise<Message> {
    const data: CreateMessageRequest = {
        appointment_id: appointmentId,
        message: messageText,
    };

    const response = await api.create<Message>(
        `/appointments/${appointmentId}/messages`,
        data,
    );

    return response;
}

/**
 * Get single message
 */
export async function getMessage(id: number | string): Promise<Message> {
    const response = await api.getById<Message>('/messages', id);
    return response;
}

/**
 * Update message (mark as read)
 */
export async function updateMessage(
    id: number | string,
    data: any,
): Promise<Message> {
    const response = await api.update<Message>('/messages', id, data);
    return response;
}

/**
 * Mark message as read
 */
export async function markMessageRead(id: number | string): Promise<Message> {
    return updateMessage(id, { is_read: true });
}

/**
 * Mark all messages in conversation as read
 */
export async function markConversationRead(
    appointmentId: number,
): Promise<void> {
    await api.patch(`/appointments/${appointmentId}/messages/mark-read`, {});
}

/**
 * Delete message
 */
export async function deleteMessage(id: number | string): Promise<void> {
    await api.destroy('/messages', id);
}

/**
 * Get unread message count
 */
export async function getUnreadCount(): Promise<number> {
    const response = await api.get<{ count: number }>('/messages/unread-count');
    return response.count || 0;
}

/**
 * Get unread messages
 */
export async function getUnreadMessages(
    page: number = 1,
    perPage: number = 50,
): Promise<PaginatedResponse<Message>> {
    const response = await api.getPaginated<Message>(
        '/messages/unread',
        page,
        perPage,
    );
    return response;
}

/**
 * Search messages
 */
export async function searchMessages(
    query: string,
    page: number = 1,
    perPage: number = 15,
): Promise<PaginatedResponse<Message>> {
    const response = await api.getPaginated<Message>(
        '/messages/search',
        page,
        perPage,
        { params: { q: query } },
    );
    return response;
}

/**
 * Archive conversation
 */
export async function archiveConversation(
    appointmentId: number,
): Promise<void> {
    await api.post(`/appointments/${appointmentId}/messages/archive`, {});
}

/**
 * Get conversation statistics
 */
export async function getConversationStats(): Promise<{
    total: number;
    unread: number;
    active: number;
}> {
    const response = await api.get<any>('/messages/stats');
    return {
        total: response.total || 0,
        unread: response.unread || 0,
        active: response.active || 0,
    };
}
