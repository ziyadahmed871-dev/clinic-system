<template>
    <AppLayout :breadcrumbs="[{ label: 'Dashboard' }]">
        <div class="space-y-6">
            <!-- Header -->
            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    Welcome back, {{ auth.user.value?.name }}
                </h1>
                <p class="mt-2 text-gray-600">
                    Manage your health and appointments
                </p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-4">
                <div class="rounded-lg bg-white p-6 shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">
                                Upcoming Appointments
                            </p>
                            <p class="mt-2 text-3xl font-bold text-gray-900">
                                {{ statistics.upcomingCount }}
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
            </div>

            <!-- Upcoming Appointments -->
            <div class="rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-2xl font-bold text-gray-900">
                            Upcoming Appointments
                        </h2>
                        <Link
                            href="/patient/appointments"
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
                    No upcoming appointments
                </div>

                <div v-else class="divide-y divide-gray-200">
                    <div
                        v-for="appointment in recentAppointments"
                        :key="appointment.id"
                        class="flex items-center justify-between p-6 hover:bg-gray-50"
                    >
                        <div class="flex-1">
                            <h3 class="font-medium text-gray-900">
                                Dr. {{ appointment.doctor?.name }}
                            </h3>
                            <p class="text-sm text-gray-600">
                                {{ appointment.doctor?.specialization }}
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

            <!-- Recent Scans -->
            <div class="rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-2xl font-bold text-gray-900">
                            Recent Medical Scans
                        </h2>
                        <Link
                            href="/patient/scans"
                            class="text-sm font-medium text-blue-600 hover:text-blue-700"
                        >
                            View all
                        </Link>
                    </div>
                </div>

                <div
                    v-if="recentScans.length === 0"
                    class="p-6 text-center text-gray-500"
                >
                    No scans yet.
                    <Link
                        href="/patient/scans/upload"
                        class="text-blue-600 hover:text-blue-700"
                        >Upload a scan</Link
                    >
                </div>

                <div v-else class="grid grid-cols-1 gap-4 p-6 md:grid-cols-2">
                    <div
                        v-for="scan in recentScans"
                        :key="scan.id"
                        class="rounded-lg border border-gray-200 p-4"
                    >
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <p class="font-medium text-gray-900 capitalize">
                                    {{ scan.scan_type.replace(/_|-/g, ' ') }}
                                </p>
                                <p class="text-sm text-gray-600">
                                    {{ formatDate(scan.created_at) }}
                                </p>
                            </div>
                            <StatusBadge :status="scan.status" type="scan" />
                        </div>
                        <div
                            v-if="scan.ai_analysis_result"
                            class="mt-3 rounded bg-blue-50 p-2 text-xs text-blue-700"
                        >
                            AI Analysis:
                            {{
                                scan.ai_confidence
                                    ? Math.round(scan.ai_confidence * 100) +
                                      '% confidence'
                                    : 'Available'
                            }}
                        </div>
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
        upcomingCount: number;
        pendingScansCount: number;
        activePrescriptionsCount: number;
        unreadCount: number;
    };
    recentAppointments: any[];
    recentScans: any[];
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
