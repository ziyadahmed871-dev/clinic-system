<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <PageHeader
            title="Appointment Details"
            :description="`${appointment.patient?.name || 'Loading...'} - ${appointment.appointment_date}`"
        />

        <div v-if="loading" class="flex items-center justify-center py-12">
            <LoadingSpinner />
        </div>

        <div
            v-else-if="error"
            class="rounded-lg border border-red-200 bg-red-50 p-4 text-red-700"
        >
            {{ error }}
        </div>

        <div v-else class="space-y-6">
            <!-- Appointment Info Card -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h2 class="mb-4 text-xl font-semibold">
                    Appointment Information
                </h2>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-500"
                            >Patient</label
                        >
                        <p class="mt-1 text-lg font-semibold">
                            {{ appointment.patient?.name }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500"
                            >Date & Time</label
                        >
                        <p class="mt-1 text-lg font-semibold">
                            {{ formatDate(appointment.appointment_date) }} at
                            {{ appointment.appointment_time }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500"
                            >Reason</label
                        >
                        <p class="mt-1">{{ appointment.reason }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500"
                            >Status</label
                        >
                        <div class="mt-1">
                            <StatusBadge
                                :status="appointment.status"
                                type="appointment"
                            />
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-500"
                            >Notes</label
                        >
                        <p class="mt-1 text-gray-700">
                            {{ appointment.notes || 'No notes' }}
                        </p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-6 flex gap-3">
                    <Link
                        :href="`/doctor/appointments/${appointment.id}/edit`"
                        class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                    >
                        Edit
                    </Link>

                    <button
                        @click="updateStatus('completed')"
                        :disabled="appointment.status === 'completed'"
                        class="rounded-lg bg-green-600 px-4 py-2 text-white hover:bg-green-700 disabled:opacity-50"
                    >
                        Mark Completed
                    </button>

                    <button
                        @click="updateStatus('cancelled')"
                        :disabled="appointment.status === 'cancelled'"
                        class="rounded-lg bg-red-600 px-4 py-2 text-white hover:bg-red-700 disabled:opacity-50"
                    >
                        Cancel
                    </button>
                </div>
            </div>

            <!-- Related Prescriptions -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h2 class="mb-4 text-xl font-semibold">
                    Prescriptions for This Appointment
                </h2>

                <div
                    v-if="relatedPrescriptions.length === 0"
                    class="text-gray-500"
                >
                    No prescriptions for this appointment
                </div>

                <div v-else class="space-y-4">
                    <div
                        v-for="rx in relatedPrescriptions"
                        :key="rx.id"
                        class="rounded-lg border border-gray-200 p-4"
                    >
                        <div class="mb-2 flex items-center justify-between">
                            <h3 class="font-semibold">
                                Prescription #{{ rx.id }}
                            </h3>
                            <StatusBadge
                                :status="rx.status"
                                type="prescription"
                            />
                        </div>
                        <p class="text-sm text-gray-600">
                            {{ rx.instructions }}
                        </p>
                        <Link
                            :href="`/doctor/prescriptions/${rx.id}`"
                            class="mt-2 text-blue-600 hover:underline"
                        >
                            View Full Prescription →
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Messages Section -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h2 class="mb-4 text-xl font-semibold">
                    Messages with Patient
                </h2>
                <Link
                    :href="`/doctor/messages?appointmentId=${appointment.id}`"
                    class="text-blue-600 hover:underline"
                >
                    View Conversation →
                </Link>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import LoadingSpinner from '@/components/LoadingSpinner.vue';
import PageHeader from '@/components/PageHeader.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { useAppointments } from '@/composables/useAppointments';
import { usePrescriptions } from '@/composables/usePrescriptions';
import AppLayout from '@/layouts/AppLayout.vue';
import type { Appointment, Prescription } from '@/types';
import { Link } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();
const appointments = useAppointments();
const prescriptions = usePrescriptions();

const appointmentId = ref<number>(parseInt(route.params.id as string));
const loading = ref(false);
const error = ref('');
const relatedPrescriptions = ref<Prescription[]>([]);

const appointment = computed(
    () => appointments.currentAppointment.value as Appointment,
);

const breadcrumbs = [
    { label: 'Dashboard', href: '/doctor/dashboard' },
    { label: 'Appointments', href: '/doctor/appointments' },
    { label: 'Details' },
];

onMounted(async () => {
    loading.value = true;
    try {
        await appointments.get(appointmentId.value);
        const allPrescriptions = await prescriptions.list({});
        relatedPrescriptions.value = allPrescriptions.filter(
            (p) => p.appointment_id === appointmentId.value,
        );
    } catch (err) {
        error.value = 'Failed to load appointment';
    } finally {
        loading.value = false;
    }
});

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('en-US', {
        weekday: 'short',
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

const updateStatus = async (status: string) => {
    try {
        loading.value = true;
        await appointments.updateStatus(appointmentId.value, status);
    } catch (err) {
        error.value = 'Failed to update appointment';
    } finally {
        loading.value = false;
    }
};
</script>
