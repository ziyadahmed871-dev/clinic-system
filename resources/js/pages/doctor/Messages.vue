<template>
    <AppLayout>
        <PageHeader
            title="Messages"
            description="Chat with your patients"
            :breadcrumbs="breadcrumbs"
        />

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Conversations List -->
            <div class="rounded-lg bg-white p-6 shadow lg:col-span-1">
                <h2 class="mb-4 text-lg font-semibold">Conversations</h2>

                <div
                    v-if="messages.isLoading.value"
                    class="flex items-center justify-center py-8"
                >
                    <LoadingSpinner />
                </div>

                <div
                    v-else-if="conversations.length === 0"
                    class="text-gray-500"
                >
                    No conversations yet
                </div>

                <div v-else class="space-y-2">
                    <button
                        v-for="conv in conversations"
                        :key="conv.id"
                        @click="selectConversation(conv.id)"
                        :class="[
                            'w-full rounded-lg p-3 text-left transition',
                            selectedConvId === conv.id
                                ? 'bg-blue-600 text-white'
                                : 'bg-gray-100 hover:bg-gray-200',
                        ]"
                    >
                        <div class="font-medium">{{ conv.patientName }}</div>
                        <div
                            class="text-xs"
                            :class="
                                selectedConvId === conv.id
                                    ? 'text-blue-100'
                                    : 'text-gray-600'
                            "
                        >
                            {{
                                conv.unreadCount > 0
                                    ? `${conv.unreadCount} unread`
                                    : 'No new messages'
                            }}
                        </div>
                    </button>
                </div>
            </div>

            <!-- Messages Thread -->
            <div class="rounded-lg bg-white p-6 shadow lg:col-span-2">
                <div
                    v-if="!selectedConvId"
                    class="flex items-center justify-center py-12 text-gray-500"
                >
                    Select a conversation to view messages
                </div>

                <div v-else class="space-y-4">
                    <h2 class="mb-4 text-lg font-semibold">
                        {{ selectedPatientName }}
                    </h2>

                    <div
                        class="max-h-96 space-y-3 overflow-y-auto rounded-lg bg-gray-50 p-4"
                    >
                        <div
                            v-if="currentMessages.length === 0"
                            class="flex items-center justify-center py-8 text-gray-500"
                        >
                            No messages yet
                        </div>

                        <div
                            v-for="msg in currentMessages"
                            :key="msg.id"
                            :class="[
                                'rounded-lg p-3',
                                msg.is_from_doctor
                                    ? 'ml-auto max-w-xs bg-blue-600 text-white'
                                    : 'mr-auto max-w-xs bg-gray-300 text-gray-900',
                            ]"
                        >
                            <p>{{ msg.message }}</p>
                            <div
                                class="mt-1 text-xs"
                                :class="
                                    msg.is_from_doctor
                                        ? 'text-blue-100'
                                        : 'text-gray-600'
                                "
                            >
                                {{ formatTime(msg.created_at) }}
                            </div>
                        </div>
                    </div>

                    <!-- Message Input -->
                    <div class="mt-4 flex gap-2">
                        <input
                            v-model="newMessage"
                            type="text"
                            placeholder="Type a message..."
                            @keyup.enter="sendMessage"
                            class="flex-1 rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:ring-blue-500"
                        />
                        <button
                            @click="sendMessage"
                            :disabled="!newMessage.trim() || sending"
                            class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                        >
                            {{ sending ? 'Sending...' : 'Send' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import LoadingSpinner from '@/components/LoadingSpinner.vue';
import PageHeader from '@/components/PageHeader.vue';
import { useMessages } from '@/composables/useMessages';
import AppLayout from '@/layouts/AppLayout.vue';
import { computed, onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();
const messages = useMessages();

const selectedConvId = ref<number | null>(null);
const newMessage = ref('');
const sending = ref(false);
const conversations = ref<any[]>([]);
const conversationMessages = ref<Map<number, any[]>>(new Map());

const breadcrumbs = [
    { label: 'Dashboard', href: '/doctor/dashboard' },
    { label: 'Messages' },
];

const currentMessages = computed(() => {
    return selectedConvId.value
        ? conversationMessages.value.get(selectedConvId.value) || []
        : [];
});

const selectedPatientName = computed(() => {
    if (!selectedConvId.value) return '';
    const conv = conversations.value.find((c) => c.id === selectedConvId.value);
    return conv?.patientName || '';
});

onMounted(async () => {
    try {
        await loadConversations();

        // If appointment ID passed, select that conversation
        if (route.query.appointmentId) {
            const apptId = parseInt(route.query.appointmentId as string);
            selectConversation(apptId);
        }
    } catch (err) {
        console.error('Failed to load messages', err);
    }
});

const loadConversations = async () => {
    try {
        const convList = await messages.getConversations();
        conversations.value = convList;
    } catch (err) {
        console.error('Failed to load conversations', err);
    }
};

const selectConversation = async (convId: number) => {
    selectedConvId.value = convId;
    try {
        const convMessages = await messages.getMessages(convId);
        conversationMessages.value.set(convId, convMessages);
        await messages.markConversationRead(convId);
    } catch (err) {
        console.error('Failed to load messages', err);
    }
};

const sendMessage = async () => {
    if (!newMessage.value.trim() || !selectedConvId.value) return;

    sending.value = true;
    try {
        const sent = await messages.sendMessage(
            selectedConvId.value,
            newMessage.value,
        );
        const convMsgs =
            conversationMessages.value.get(selectedConvId.value) || [];
        convMsgs.push(sent);
        conversationMessages.value.set(selectedConvId.value, convMsgs);
        newMessage.value = '';
    } catch (err) {
        console.error('Failed to send message', err);
    } finally {
        sending.value = false;
    }
};

const formatTime = (date: string) => {
    return new Date(date).toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>
