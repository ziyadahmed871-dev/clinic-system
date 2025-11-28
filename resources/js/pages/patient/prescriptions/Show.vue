<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <PageHeader
            title="Prescription Details"
            :description="`Prescribed by Dr. ${prescription.doctor?.name || 'Loading...'}`"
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
            <!-- Prescription Info Card -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h2 class="mb-4 text-xl font-semibold">
                    Prescription Information
                </h2>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-500"
                            >Prescribed By</label
                        >
                        <p class="mt-1 text-lg font-semibold">
                            {{ prescription.doctor?.name }}
                        </p>
                        <p class="text-sm text-gray-600">
                            {{ prescription.doctor?.specialization }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500"
                            >Status</label
                        >
                        <div class="mt-1">
                            <StatusBadge
                                :status="prescription.status"
                                type="prescription"
                            />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500"
                            >Issued Date</label
                        >
                        <p class="mt-1">
                            {{ formatDate(prescription.created_at) }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500"
                            >Related Appointment</label
                        >
                        <Link
                            v-if="prescription.appointment_id"
                            :href="`/patient/appointments/${prescription.appointment_id}`"
                            class="mt-1 text-blue-600 hover:underline"
                        >
                            View Appointment →
                        </Link>
                        <p v-else class="mt-1 text-gray-500">
                            Not related to an appointment
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-500"
                            >Instructions</label
                        >
                        <p class="mt-1 whitespace-pre-wrap text-gray-700">
                            {{ prescription.instructions }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Medications -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h2 class="mb-4 text-xl font-semibold">Medications</h2>

                <div
                    v-if="prescription.medications?.length === 0"
                    class="text-gray-500"
                >
                    No medications for this prescription
                </div>

                <div v-else class="space-y-4">
                    <div
                        v-for="(med, index) in prescription.medications"
                        :key="index"
                        class="rounded-lg border border-gray-200 p-4"
                    >
                        <div class="mb-2 flex items-start justify-between">
                            <div>
                                <h3 class="font-semibold">{{ med.name }}</h3>
                                <p class="text-sm text-gray-600">
                                    {{ med.dosage }} - {{ med.frequency }}
                                </p>
                            </div>
                            <span
                                class="rounded-full bg-blue-100 px-3 py-1 text-sm text-blue-700"
                            >
                                {{ med.quantity }} units
                            </span>
                        </div>
                        <p v-if="med.notes" class="text-sm text-gray-700">
                            {{ med.notes }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Doctor Contact -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h2 class="mb-4 text-xl font-semibold">Questions?</h2>
                <p class="mb-4 text-gray-600">
                    Contact your doctor if you have any questions about this
                    prescription.
                </p>
                <Link
                    :href="`/patient/messages?appointmentId=${prescription.appointment_id}`"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                >
                    Send Message to Doctor
                </Link>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import LoadingSpinner from '@/components/LoadingSpinner.vue';
import PageHeader from '@/components/PageHeader.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { usePrescriptions } from '@/composables/usePrescriptions';
import AppLayout from '@/layouts/AppLayout.vue';
import type { Prescription } from '@/types';
import { Link } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();
const prescriptions = usePrescriptions();

const prescriptionId = ref<number>(parseInt(route.params.id as string));
const loading = ref(false);
const error = ref('');

const prescription = computed(
    () => prescriptions.currentPrescription.value as Prescription,
);

const breadcrumbs = [
    { label: 'Dashboard', href: '/patient/dashboard' },
    { label: 'Prescriptions', href: '/patient/prescriptions' },
    { label: 'Details' },
];

onMounted(async () => {
    loading.value = true;
    try {
        await prescriptions.get(prescriptionId.value);
    } catch (err) {
        error.value = 'Failed to load prescription';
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
</script>
