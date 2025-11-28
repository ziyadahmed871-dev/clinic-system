<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <PageHeader
            title="Create Prescription"
            description="Issue a new prescription to a patient"
        />

        <div class="rounded-lg bg-white p-6 shadow">
            <form @submit.prevent="submit" class="space-y-6">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <!-- Patient Selection -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700"
                            >Patient *</label
                        >
                        <select
                            v-model="form.patient_id"
                            required
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                            <option value="">Select a patient...</option>
                            <option
                                v-for="patient in patients"
                                :key="patient.id"
                                :value="patient.id"
                            >
                                {{ patient.name }} ({{ patient.email }})
                            </option>
                        </select>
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
                        placeholder="Dosage instructions and duration..."
                        required
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    />
                </div>

                <!-- Medications -->
                <div>
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="text-lg font-semibold">Medications *</h3>
                        <button
                            type="button"
                            @click="addMedication"
                            class="rounded-lg bg-green-600 px-3 py-1 text-sm text-white hover:bg-green-700"
                        >
                            + Add Medication
                        </button>
                    </div>

                    <div
                        v-if="form.medications.length === 0"
                        class="rounded-lg border border-yellow-200 bg-yellow-50 p-4 text-yellow-700"
                    >
                        Add at least one medication to the prescription
                    </div>

                    <div v-else class="space-y-4">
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
                                        placeholder="e.g., Aspirin"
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
                                        placeholder="e.g., 500mg"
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
                                        placeholder="e.g., 30"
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
                                        placeholder="e.g., Take with food"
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
                        :disabled="loading || form.medications.length === 0"
                        class="rounded-lg bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                    >
                        {{ loading ? 'Creating...' : 'Create Prescription' }}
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
import PageHeader from '@/components/PageHeader.vue';
import { useApi } from '@/composables/useApi';
import { useAppointments } from '@/composables/useAppointments';
import { usePrescriptions } from '@/composables/usePrescriptions';
import AppLayout from '@/layouts/AppLayout.vue';
import type { Patient } from '@/types';
import { Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';

const prescriptions = usePrescriptions();
const appointments = useAppointments();
const api = useApi();

const loading = ref(false);
const patients = ref<Patient[]>([]);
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

const breadcrumbs = [
    { label: 'Dashboard', href: '/doctor/dashboard' },
    { label: 'Prescriptions', href: '/doctor/prescriptions' },
    { label: 'Create' },
];

onMounted(async () => {
    try {
        const response = await api.get<Patient[]>('/patients');
        patients.value = response;
        await appointments.list({});
    } catch (err) {
        console.error('Failed to load data', err);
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
        await prescriptions.create(form.value);
        window.location.href = '/doctor/prescriptions';
    } catch (err: any) {
        errors.value = err.response?.data?.errors || { message: [err.message] };
    } finally {
        loading.value = false;
    }
};
</script>
