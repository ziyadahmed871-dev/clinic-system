<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <PageHeader
            title="Edit Appointment"
            description="Update appointment details"
        />

        <div class="rounded-lg bg-white p-6 shadow">
            <form @submit.prevent="submit" class="space-y-6">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <!-- Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700"
                            >Date *</label
                        >
                        <input
                            v-model="form.appointment_date"
                            type="date"
                            required
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        />
                    </div>

                    <!-- Time -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700"
                            >Time *</label
                        >
                        <input
                            v-model="form.appointment_time"
                            type="time"
                            required
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        />
                    </div>

                    <!-- Reason -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700"
                            >Reason *</label
                        >
                        <input
                            v-model="form.reason"
                            type="text"
                            required
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        />
                    </div>
                </div>

                <!-- Notes -->
                <div>
                    <label class="block text-sm font-medium text-gray-700"
                        >Notes</label
                    >
                    <textarea
                        v-model="form.notes"
                        rows="4"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    />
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
                        {{ loading ? 'Saving...' : 'Save Changes' }}
                    </button>
                    <Link
                        href="/doctor/appointments"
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
import { useAppointments } from '@/composables/useAppointments';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();
const appointments = useAppointments();

const appointmentId = ref<number>(parseInt(route.params.id as string));
const loading = ref(false);
const errors = ref(null);

const form = ref({
    appointment_date: '',
    appointment_time: '',
    reason: '',
    notes: '',
});

const breadcrumbs = [
    { label: 'Dashboard', href: '/doctor/dashboard' },
    { label: 'Appointments', href: '/doctor/appointments' },
    { label: 'Edit' },
];

onMounted(async () => {
    await appointments.get(appointmentId.value);
    const apt = appointments.currentAppointment.value;
    if (apt) {
        form.value = {
            appointment_date: apt.appointment_date,
            appointment_time: apt.appointment_time,
            reason: apt.reason,
            notes: apt.notes || '',
        };
    }
});

const submit = async () => {
    loading.value = true;
    errors.value = null;

    try {
        await appointments.update(appointmentId.value, form.value);
        window.location.href = '/doctor/appointments';
    } catch (err: any) {
        errors.value = err.response?.data?.errors || { message: [err.message] };
    } finally {
        loading.value = false;
    }
};
</script>
