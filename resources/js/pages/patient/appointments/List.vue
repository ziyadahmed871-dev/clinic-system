<template>
    <AppLayout>
        <PageHeader
            title="Appointments"
            description="View all your appointments"
            :breadcrumbs="breadcrumbs"
        />

        <!-- Filters -->
        <div class="mb-6 space-y-4 rounded-lg bg-white p-6 shadow">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700"
                        >Status</label
                    >
                    <select
                        v-model="filters.status"
                        @change="loadAppointments()"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    >
                        <option value="">All Statuses</option>
                        <option value="scheduled">Scheduled</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700"
                        >From Date</label
                    >
                    <input
                        v-model="filters.dateFrom"
                        @change="loadAppointments()"
                        type="date"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700"
                        >To Date</label
                    >
                    <input
                        v-model="filters.dateTo"
                        @change="loadAppointments()"
                        type="date"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    />
                </div>
            </div>
        </div>

        <!-- Loading State -->
        <div
            v-if="appointments.isLoading.value"
            class="flex items-center justify-center py-12"
        >
            <LoadingSpinner />
        </div>

        <!-- Error State -->
        <div
            v-else-if="appointments.error.value"
            class="rounded-lg border border-red-200 bg-red-50 p-4 text-red-700"
        >
            {{ appointments.error.value }}
        </div>

        <!-- Appointments List -->
        <div v-else class="space-y-4">
            <div
                v-if="appointments.appointments.value.length === 0"
                class="rounded-lg bg-white p-12 text-center text-gray-500"
            >
                No appointments found
            </div>

            <div v-else class="space-y-4">
                <AppointmentCard
                    v-for="appt in appointments.appointments.value"
                    :key="appt.id"
                    :appointment="appt"
                    @view="viewAppointment"
                />
            </div>

            <!-- Pagination -->
            <AppPagination
                v-if="appointments.pagination"
                :current-page="appointments.pagination.currentPage"
                :total-pages="appointments.pagination.totalPages"
                @page-change="loadAppointments"
            />
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import AppointmentCard from '@/components/AppointmentCard.vue';
import AppPagination from '@/components/AppPagination.vue';
import LoadingSpinner from '@/components/LoadingSpinner.vue';
import PageHeader from '@/components/PageHeader.vue';
import { useAppointments } from '@/composables/useAppointments';
import AppLayout from '@/layouts/AppLayout.vue';
import { onMounted, ref } from 'vue';

const appointments = useAppointments();

const filters = ref({
    status: '',
    dateFrom: '',
    dateTo: '',
});

const breadcrumbs = [
    { label: 'Dashboard', href: '/patient/dashboard' },
    { label: 'Appointments' },
];

onMounted(() => {
    loadAppointments();
});

const loadAppointments = async () => {
    const filterObj = {
        status: filters.value.status || undefined,
        from: filters.value.dateFrom || undefined,
        to: filters.value.dateTo || undefined,
    };

    await appointments.list(filterObj, 1, 15);
};

const viewAppointment = (id: number) => {
    window.location.href = `/patient/appointments/${id}`;
};
</script>
