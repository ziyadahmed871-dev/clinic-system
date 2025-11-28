<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <PageHeader
            title="Prescription Details"
            :description="`${prescription.patient?.name || 'Loading...'}`"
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
                            >Patient</label
                        >
                        <p class="mt-1 text-lg font-semibold">
                            {{ prescription.patient?.name }}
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
                            >Appointment</label
                        >
                        <Link
                            v-if="prescription.appointment_id"
                            :href="`/doctor/appointments/${prescription.appointment_id}`"
                            class="mt-1 text-blue-600 hover:underline"
                        >
                            View Appointment →
                        </Link>
                        <p v-else class="mt-1 text-gray-500">No appointment</p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-500"
                            >Instructions</label
                        >
                        <p class="mt-1 text-gray-700">
                            {{ prescription.instructions || 'No instructions' }}
                        </p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-6 flex gap-3">
                    <Link
                        :href="`/doctor/prescriptions/${prescription.id}/edit`"
                        class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                    >
                        Edit
                    </Link>

                    <button
                        @click="updateStatus('completed')"
                        :disabled="prescription.status === 'completed'"
                        class="rounded-lg bg-green-600 px-4 py-2 text-white hover:bg-green-700 disabled:opacity-50"
                    >
                        Mark Completed
                    </button>

                    <button
                        @click="updateStatus('cancelled')"
                        :disabled="prescription.status === 'cancelled'"
                        class="rounded-lg bg-red-600 px-4 py-2 text-white hover:bg-red-700 disabled:opacity-50"
                    >
                        Cancel
                    </button>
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
    { label: 'Dashboard', href: '/doctor/dashboard' },
    { label: 'Prescriptions', href: '/doctor/prescriptions' },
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

const updateStatus = async (status: string) => {
    try {
        loading.value = true;
        await prescriptions.updateStatus(prescriptionId.value, status);
    } catch (err) {
        error.value = 'Failed to update prescription';
    } finally {
        loading.value = false;
    }
};
</script>
