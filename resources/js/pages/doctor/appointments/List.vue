<template>
    <AppLayout>
        <PageHeader
            title="Appointments"
            description="Manage all appointments"
            :breadcrumbs="breadcrumbs"
        >
            <Link
                href="/doctor/appointments/create"
                class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
            >
                <PlusIcon class="h-5 w-5" />
                Create Appointment
            </Link>
        </PageHeader>

        <!-- Filters -->
        <div class="mb-6 space-y-4 rounded-lg bg-white p-6 shadow">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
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

                <div>
                    <label class="block text-sm font-medium text-gray-700"
                        >Search Patient</label
                    >
                    <input
                        v-model="searchQuery"
                        @input="loadAppointments()"
                        type="text"
                        placeholder="Search by name or email..."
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

        <!-- Appointments Table -->
        <div v-else class="space-y-4">
            <AppTable
                :columns="tableColumns"
                :data="appointments.appointments.value"
                :loading="appointments.isLoading.value"
            >
                <template #status="{ row }">
                    <StatusBadge :status="row.status" type="appointment" />
                </template>

                <template #actions="{ row }">
                    <div class="flex gap-2">
                        <Link
                            :href="`/doctor/appointments/${row.id}`"
                            class="rounded px-3 py-1 text-sm text-blue-600 hover:bg-blue-50"
                        >
                            View
                        </Link>
                        <Link
                            :href="`/doctor/appointments/${row.id}/edit`"
                            class="rounded px-3 py-1 text-sm text-green-600 hover:bg-green-50"
                        >
                            Edit
                        </Link>
                        <button
                            @click="deleteAppointment(row.id)"
                            class="rounded px-3 py-1 text-sm text-red-600 hover:bg-red-50"
                        >
                            Delete
                        </button>
                    </div>
                </template>
            </AppTable>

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
import AppPagination from '@/components/AppPagination.vue';
import AppTable from '@/components/AppTable.vue';
import LoadingSpinner from '@/components/LoadingSpinner.vue';
import PageHeader from '@/components/PageHeader.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { useAppointments } from '@/composables/useAppointments';
import AppLayout from '@/layouts/AppLayout.vue';
import { PlusIcon } from '@heroicons/vue/24/outline';
import { Link, usePage } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';

const appointments = useAppointments();
const page = usePage();

const filters = ref({
    status: '',
    dateFrom: '',
    dateTo: '',
});

const searchQuery = ref('');

const breadcrumbs = [
    { label: 'Dashboard', href: '/doctor/dashboard' },
    { label: 'Appointments' },
];

const tableColumns = [
    { key: 'id', label: 'ID' },
    { key: 'patient', label: 'Patient Name', sortable: true },
    { key: 'appointment_date', label: 'Date', sortable: true },
    { key: 'appointment_time', label: 'Time' },
    { key: 'reason', label: 'Reason' },
    { key: 'status', label: 'Status', sortable: true },
    { key: 'actions', label: 'Actions' },
];

onMounted(() => {
    loadAppointments();
});

const loadAppointments = async () => {
    const filterObj = {
        status: filters.value.status || undefined,
        from: filters.value.dateFrom || undefined,
        to: filters.value.dateTo || undefined,
        search: searchQuery.value || undefined,
    };

    await appointments.list(filterObj, 1, 15);
};

const deleteAppointment = async (id: number) => {
    if (confirm('Are you sure you want to delete this appointment?')) {
        try {
            await appointments.destroy(id);
            await loadAppointments();
        } catch (error) {
            console.error('Delete failed:', error);
        }
    }
};
</script>
