<template>
    <AppLayout>
        <PageHeader
            title="Medical Scans"
            description="View and manage your medical scans"
            :breadcrumbs="breadcrumbs"
        >
            <Link
                href="/patient/scans/upload"
                class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
            >
                <PlusIcon class="h-5 w-5" />
                Upload Scan
            </Link>
        </PageHeader>

        <!-- Filters -->
        <div class="mb-6 space-y-4 rounded-lg bg-white p-6 shadow">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700"
                        >Scan Type</label
                    >
                    <select
                        v-model="filters.type"
                        @change="loadScans()"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    >
                        <option value="">All Types</option>
                        <option value="xray">X-Ray</option>
                        <option value="ct">CT Scan</option>
                        <option value="mri">MRI</option>
                        <option value="ultrasound">Ultrasound</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700"
                        >Status</label
                    >
                    <select
                        v-model="filters.status"
                        @change="loadScans()"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    >
                        <option value="">All Statuses</option>
                        <option value="pending">Pending Analysis</option>
                        <option value="analyzed">Analyzed</option>
                        <option value="reviewed">Reviewed</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700"
                        >From Date</label
                    >
                    <input
                        v-model="filters.dateFrom"
                        @change="loadScans()"
                        type="date"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    />
                </div>
            </div>
        </div>

        <!-- Loading State -->
        <div
            v-if="scans.isLoading.value"
            class="flex items-center justify-center py-12"
        >
            <LoadingSpinner />
        </div>

        <!-- Error State -->
        <div
            v-else-if="scans.error.value"
            class="rounded-lg border border-red-200 bg-red-50 p-4 text-red-700"
        >
            {{ scans.error.value }}
        </div>

        <!-- Scans Gallery -->
        <div v-else class="space-y-4">
            <div
                v-if="scans.scans.value.length === 0"
                class="rounded-lg bg-white p-12 text-center text-gray-500"
            >
                No scans uploaded yet
            </div>

            <div
                v-else
                class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3"
            >
                <ScanCard
                    v-for="scan in scans.scans.value"
                    :key="scan.id"
                    :scan="scan"
                    @view="viewScan"
                />
            </div>

            <!-- Pagination -->
            <AppPagination
                v-if="scans.pagination"
                :current-page="scans.pagination.currentPage"
                :total-pages="scans.pagination.totalPages"
                @page-change="loadScans"
            />
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import AppPagination from '@/components/AppPagination.vue';
import LoadingSpinner from '@/components/LoadingSpinner.vue';
import PageHeader from '@/components/PageHeader.vue';
import ScanCard from '@/components/ScanCard.vue';
import { useScans } from '@/composables/useScans';
import AppLayout from '@/layouts/AppLayout.vue';
import { PlusIcon } from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';

const scans = useScans();

const filters = ref({
    type: '',
    status: '',
    dateFrom: '',
});

const breadcrumbs = [
    { label: 'Dashboard', href: '/patient/dashboard' },
    { label: 'Scans' },
];

onMounted(() => {
    loadScans();
});

const loadScans = async () => {
    const filterObj = {
        type: filters.value.type || undefined,
        status: filters.value.status || undefined,
        from: filters.value.dateFrom || undefined,
    };

    await scans.list(filterObj, 1, 12);
};

const viewScan = (id: number) => {
    window.location.href = `/patient/scans/${id}`;
};
</script>
