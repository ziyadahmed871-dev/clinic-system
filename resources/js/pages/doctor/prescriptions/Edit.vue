<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <PageHeader
            title="Edit Prescription"
            description="Update prescription details"
        />

        <div v-if="loading" class="flex items-center justify-center py-12">
            <LoadingSpinner />
        </div>

        <div v-else class="rounded-lg bg-white p-6 shadow">
            <form @submit.prevent="submit" class="space-y-6">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <!-- Patient Display (Read-only) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700"
                            >Patient</label
                        >
                        <input
                            type="text"
                            :value="prescription.patient?.name"
                            disabled
                            class="mt-1 block w-full rounded-lg border-gray-300 bg-gray-100 shadow-sm"
                        />
                    </div>

                    <!-- Appointment Selection (Optional) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700"
                            >Related Appointment</label
                        >
                        <select
                            v-model="form.appointment_id"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                            <option value="">
                                Not related to an appointment
                            </option>
                            <option
                                v-for="appt in appointments"
                                :key="appt.id"
                                :value="appt.id"
                            >
                                {{ appt.patient?.name }} -
                                {{ formatDate(appt.appointment_date) }}
                            </option>
                        </select>
                    </div>
                </div>

                <!-- Instructions -->
                <div>
                    <label class="block text-sm font-medium text-gray-700"
                        >Instructions *</label
                    >
                    <textarea
                        v-model="form.instructions"
                        rows="4"
                        required
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    />
                </div>

                <!-- Medications -->
                <div>
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="text-lg font-semibold">Medications</h3>
                        <button
                            type="button"
                            @click="addMedication"
                            class="rounded-lg bg-green-600 px-3 py-1 text-sm text-white hover:bg-green-700"
                        >
                            + Add Medication
                        </button>
                    </div>

                    <div class="space-y-4">
                        <div
                            v-for="(med, index) in form.medications"
                            :key="index"
                            class="rounded-lg border border-gray-300 p-4"
                        >
                            <div class="mb-4 flex items-center justify-between">
                                <h4 class="font-medium">
                                    Medication {{ index + 1 }}
                                </h4>
                                <button
                                    type="button"
                                    @click="removeMedication(index)"
                                    class="text-red-600 hover:text-red-700"
                                >
                                    Remove
                                </button>
                            </div>

                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700"
                                        >Name *</label
                                    >
                                    <input
                                        v-model="med.name"
                                        type="text"
                                        required
                                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    />
                                </div>

                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700"
                                        >Dosage *</label
                                    >
                                    <input
                                        v-model="med.dosage"
                                        type="text"
                                        required
                                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    />
                                </div>

                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700"
                                        >Frequency *</label
                                    >
                                    <select
                                        v-model="med.frequency"
                                        required
                                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    >
                                        <option value="">
                                            Select frequency...
                                        </option>
                                        <option value="once daily">
                                            Once daily
                                        </option>
                                        <option value="twice daily">
                                            Twice daily
                                        </option>
                                        <option value="three times daily">
                                            Three times daily
                                        </option>
                                        <option value="as needed">
                                            As needed
                                        </option>
                                    </select>
                                </div>

                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700"
                                        >Quantity *</label
                                    >
                                    <input
                                        v-model.number="med.quantity"
                                        type="number"
                                        required
                                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    />
                                </div>

                                <div class="md:col-span-2">
                                    <label
                                        class="block text-sm font-medium text-gray-700"
                                        >Notes</label
                                    >
                                    <textarea
                                        v-model="med.notes"
                                        rows="2"
                                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Error Display -->
                <FormError v-if="errors" :errors="errors" />

                <!-- Buttons -->
                <div class="flex gap-3">
                    <button
                        type="submit"
                        :disabled="loading"
                        class="rounded-lg bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                    >
                        {{ loading ? 'Updating...' : 'Update Prescription' }}
                    </button>
                    <Link
                        href="/doctor/prescriptions"
                        class="rounded-lg border border-gray-300 px-6 py-2 hover:bg-gray-50"
                    >
                        Cancel
                    </Link>
                </div>
            </form>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import FormError from '@/components/FormError.vue';
import LoadingSpinner from '@/components/LoadingSpinner.vue';
import PageHeader from '@/components/PageHeader.vue';
import { useAppointments } from '@/composables/useAppointments';
import { usePrescriptions } from '@/composables/usePrescriptions';
import AppLayout from '@/layouts/AppLayout.vue';
import type { Prescription } from '@/types';
import { Link } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();
const prescriptions = usePrescriptions();
const appointmentsComposable = useAppointments();

const prescriptionId = ref<number>(parseInt(route.params.id as string));
const loading = ref(false);
const errors = ref(null);

const form = ref({
    patient_id: '',
    appointment_id: '',
    instructions: '',
    medications: [] as Array<{
        name: string;
        dosage: string;
        frequency: string;
        quantity: number;
        notes: string;
    }>,
});

const prescription = computed(
    () => prescriptions.currentPrescription.value as Prescription,
);

const breadcrumbs = [
    { label: 'Dashboard', href: '/doctor/dashboard' },
    { label: 'Prescriptions', href: '/doctor/prescriptions' },
    { label: 'Edit' },
];

onMounted(async () => {
    loading.value = true;
    try {
        await prescriptions.get(prescriptionId.value);
        await appointmentsComposable.list({});

        if (prescription.value) {
            form.value = {
                patient_id: prescription.value.patient_id || '',
                appointment_id: prescription.value.appointment_id || '',
                instructions: prescription.value.instructions || '',
                medications: prescription.value.medications || [],
            };
        }
    } catch (err) {
        console.error('Failed to load prescription', err);
    } finally {
        loading.value = false;
    }
});

const addMedication = () => {
    form.value.medications.push({
        name: '',
        dosage: '',
        frequency: '',
        quantity: 0,
        notes: '',
    });
};

const removeMedication = (index: number) => {
    form.value.medications.splice(index, 1);
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('en-US', {
        weekday: 'short',
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

const submit = async () => {
    loading.value = true;
    errors.value = null;

    try {
        await prescriptions.update(prescriptionId.value, form.value);
        window.location.href = '/doctor/prescriptions';
    } catch (err: any) {
        errors.value = err.response?.data?.errors || { message: [err.message] };
    } finally {
        loading.value = false;
    }
};
</script>
