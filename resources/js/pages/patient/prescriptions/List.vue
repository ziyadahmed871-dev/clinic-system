<template>
    <AppLayout>
        <PageHeader
            title="Prescriptions"
            description="View all your prescriptions"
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
                        @change="loadPrescriptions()"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    >
                        <option value="">All Statuses</option>
                        <option value="active">Active</option>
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
                        @change="loadPrescriptions()"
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
                        @change="loadPrescriptions()"
                        type="date"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    />
                </div>
            </div>
        </div>

        <!-- Loading State -->
        <div
            v-if="prescriptions.isLoading.value"
            class="flex items-center justify-center py-12"
        >
            <LoadingSpinner />
        </div>

        <!-- Error State -->
        <div
            v-else-if="prescriptions.error.value"
            class="rounded-lg border border-red-200 bg-red-50 p-4 text-red-700"
        >
            {{ prescriptions.error.value }}
        </div>

        <!-- Prescriptions List -->
        <div v-else class="space-y-4">
            <div
                v-if="prescriptions.prescriptions.value.length === 0"
                class="rounded-lg bg-white p-12 text-center text-gray-500"
            >
                No prescriptions found
            </div>

            <div v-else class="space-y-4">
                <PrescriptionCard
                    v-for="rx in prescriptions.prescriptions.value"
                    :key="rx.id"
                    :prescription="rx"
                    @view="viewPrescription"
                />
            </div>

            <!-- Pagination -->
            <AppPagination
                v-if="prescriptions.pagination"
                :current-page="prescriptions.pagination.currentPage"
                :total-pages="prescriptions.pagination.totalPages"
                @page-change="loadPrescriptions"
            />
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import AppPagination from '@/components/AppPagination.vue';
import LoadingSpinner from '@/components/LoadingSpinner.vue';
import PageHeader from '@/components/PageHeader.vue';
import PrescriptionCard from '@/components/PrescriptionCard.vue';
import { usePrescriptions } from '@/composables/usePrescriptions';
import AppLayout from '@/layouts/AppLayout.vue';
import { onMounted, ref } from 'vue';

const prescriptions = usePrescriptions();

const filters = ref({
    status: '',
    dateFrom: '',
    dateTo: '',
});

const breadcrumbs = [
    { label: 'Dashboard', href: '/patient/dashboard' },
    { label: 'Prescriptions' },
];

onMounted(() => {
    loadPrescriptions();
});

const loadPrescriptions = async () => {
    const filterObj = {
        status: filters.value.status || undefined,
        from: filters.value.dateFrom || undefined,
        to: filters.value.dateTo || undefined,
    };

    await prescriptions.list(filterObj, 1, 15);
};

const viewPrescription = (id: number) => {
    window.location.href = `/patient/prescriptions/${id}`;
};
</script>
