<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <PageHeader
            title="Prescriptions"
            description="Manage all prescriptions"
        >
            <Link
                href="/doctor/prescriptions/create"
                class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
            >
                <PlusIcon class="h-5 w-5" />
                Create Prescription
            </Link>
        </PageHeader>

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
                        >Search Patient</label
                    >
                    <input
                        v-model="searchQuery"
                        @input="loadPrescriptions()"
                        type="text"
                        placeholder="Search by name..."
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

        <!-- Prescriptions Grid -->
        <div v-else class="space-y-4">
            <div
                v-if="prescriptions.prescriptions.value.length === 0"
                class="text-center text-gray-500"
            >
                No prescriptions found
            </div>

            <div v-else class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <PrescriptionCard
                    v-for="rx in prescriptions.prescriptions.value"
                    :key="rx.id"
                    :prescription="rx"
                    @view="viewPrescription"
                    @edit="editPrescription"
                    @delete="deletePrescription"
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
import { PlusIcon } from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';

const prescriptions = usePrescriptions();

const filters = ref({
    status: '',
});

const searchQuery = ref('');

const breadcrumbs = [
    { label: 'Dashboard', href: '/doctor/dashboard' },
    { label: 'Prescriptions' },
];

onMounted(() => {
    loadPrescriptions();
});

const loadPrescriptions = async () => {
    const filterObj = {
        status: filters.value.status || undefined,
    };

    await prescriptions.list(filterObj, 1, 15);
};

const viewPrescription = (id: number) => {
    window.location.href = `/doctor/prescriptions/${id}`;
};

const editPrescription = (id: number) => {
    window.location.href = `/doctor/prescriptions/${id}/edit`;
};

const deletePrescription = async (id: number) => {
    if (confirm('Are you sure you want to delete this prescription?')) {
        try {
            await prescriptions.destroy(id);
            await loadPrescriptions();
        } catch (error) {
            console.error('Delete failed:', error);
        }
    }
};
</script>
