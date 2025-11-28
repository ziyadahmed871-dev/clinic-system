<template>
    <div class="rounded-lg bg-white shadow transition-shadow hover:shadow-lg">
        <div class="border-b border-gray-200 p-4">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0 flex-1">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Dr. {{ appointment.doctor?.name || 'Unknown Doctor' }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ appointment.doctor?.specialization || 'Specialist' }}
                    </p>
                </div>
                <StatusBadge :status="appointment.status" type="appointment" />
            </div>
        </div>

        <div class="space-y-3 p-4">
            <div class="flex items-center gap-3 text-gray-700">
                <CalendarIcon class="h-5 w-5 flex-shrink-0 text-gray-400" />
                <span>{{ formatDate(appointment.appointment_date) }}</span>
            </div>

            <div class="flex items-center gap-3 text-gray-700">
                <ClockIcon class="h-5 w-5 flex-shrink-0 text-gray-400" />
                <span>{{ appointment.appointment_time }}</span>
            </div>

            <div v-if="appointment.reason" class="flex items-start gap-3">
                <DocumentTextIcon
                    class="mt-0.5 h-5 w-5 flex-shrink-0 text-gray-400"
                />
                <p class="text-sm text-gray-700">{{ appointment.reason }}</p>
            </div>

            <div
                v-if="appointment.notes"
                class="flex items-start gap-3 border-t border-gray-200 pt-2"
            >
                <ChatBubbleLeftIcon
                    class="mt-0.5 h-5 w-5 flex-shrink-0 text-gray-400"
                />
                <p class="text-sm text-gray-700">{{ appointment.notes }}</p>
            </div>
        </div>

        <div class="flex gap-2 border-t border-gray-200 bg-gray-50 px-4 py-3">
            <button
                @click="$emit('view')"
                type="button"
                class="flex-1 rounded-md px-3 py-2 text-sm font-medium text-blue-600 transition-colors hover:bg-blue-50"
            >
                View Details
            </button>
            <button
                @click="$emit('edit')"
                type="button"
                class="flex-1 rounded-md px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100"
            >
                Edit
            </button>
            <button
                @click="$emit('delete')"
                type="button"
                class="flex-1 rounded-md px-3 py-2 text-sm font-medium text-red-600 transition-colors hover:bg-red-50"
            >
                Cancel
            </button>
        </div>
    </div>
</template>

<script setup lang="ts">
import { type Appointment } from '@/types';
import {
    CalendarIcon,
    ChatBubbleLeftIcon,
    ClockIcon,
    DocumentTextIcon,
} from '@heroicons/vue/24/outline';
import StatusBadge from './StatusBadge.vue';

interface Props {
    appointment: Appointment;
}

interface Emits {
    view: [];
    edit: [];
    delete: [];
}

defineProps<Props>();
defineEmits<Emits>();

const formatDate = (dateString: string): string => {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        weekday: 'short',
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};
</script>
