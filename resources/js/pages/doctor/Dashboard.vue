<template>
    <AppLayout :breadcrumbs="[{ label: 'Dashboard' }]">
        <div class="space-y-6">
            <!-- Header -->
            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    Welcome back, {{ auth.user.value?.name }}
                </h1>
                <p class="mt-2 text-gray-600">
                    Here's what's happening in your clinic today
                </p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-4">
                <div class="rounded-lg bg-white p-6 shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">
                                Today's Appointments
                            </p>
                            <p class="mt-2 text-3xl font-bold text-gray-900">
                                {{ statistics.todayCount }}
                            </p>
                        </div>
                        <CalendarIcon
                            class="h-12 w-12 text-blue-500 opacity-20"
                        />
                    </div>
                </div>

                <div class="rounded-lg bg-white p-6 shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">
                                Pending Scans
                            </p>
                            <p class="mt-2 text-3xl font-bold text-gray-900">
                                {{ statistics.pendingScansCount }}
                            </p>
                        </div>
                        <PhotoIcon
                            class="h-12 w-12 text-purple-500 opacity-20"
                        />
                    </div>
                </div>

                <div class="rounded-lg bg-white p-6 shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">
                                Unread Messages
                            </p>
                            <p class="mt-2 text-3xl font-bold text-gray-900">
                                {{ statistics.unreadCount }}
                            </p>
                        </div>
                        <ChatBubbleLeftIcon
                            class="h-12 w-12 text-green-500 opacity-20"
                        />
                    </div>
                </div>

                <div class="rounded-lg bg-white p-6 shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">
                                Active Prescriptions
                            </p>
                            <p class="mt-2 text-3xl font-bold text-gray-900">
                                {{ statistics.activePrescriptionsCount }}
                            </p>
                        </div>
                        <DocumentIcon
                            class="h-12 w-12 text-yellow-500 opacity-20"
                        />
                    </div>
                </div>
            </div>

            <!-- Recent Appointments -->
            <div class="rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-2xl font-bold text-gray-900">
                            Recent Appointments
                        </h2>
                        <Link
                            href="/doctor/appointments"
                            class="text-sm font-medium text-blue-600 hover:text-blue-700"
                        >
                            View all
                        </Link>
                    </div>
                </div>

                <div
                    v-if="recentAppointments.length === 0"
                    class="p-6 text-center text-gray-500"
                >
                    No appointments yet
                </div>

                <div v-else class="divide-y divide-gray-200">
                    <div
                        v-for="appointment in recentAppointments"
                        :key="appointment.id"
                        class="flex items-center justify-between p-6 hover:bg-gray-50"
                    >
                        <div class="flex-1">
                            <h3 class="font-medium text-gray-900">
                                {{ appointment.patient?.name }}
                            </h3>
                            <p class="text-sm text-gray-600">
                                {{ appointment.reason }}
                            </p>
                            <p class="mt-1 text-xs text-gray-500">
                                {{ formatDate(appointment.appointment_date) }}
                                at {{ appointment.appointment_time }}
                            </p>
                        </div>
                        <StatusBadge
                            :status="appointment.status"
                            type="appointment"
                        />
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import StatusBadge from '@/components/StatusBadge.vue';
import { useAuth } from '@/composables/useAuth';
import AppLayout from '@/layouts/AppLayout.vue';
import {
    CalendarIcon,
    ChatBubbleLeftIcon,
    DocumentIcon,
    PhotoIcon,
} from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3';

interface DashboardProps {
    statistics: {
        todayCount: number;
        pendingScansCount: number;
        unreadCount: number;
        activePrescriptionsCount: number;
    };
    recentAppointments: any[];
    recentPrescriptions: any[];
}

defineProps<DashboardProps>();

const auth = useAuth();

const formatDate = (dateString: string): string => {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        weekday: 'short',
        month: 'short',
        day: 'numeric',
    });
};
</script>
