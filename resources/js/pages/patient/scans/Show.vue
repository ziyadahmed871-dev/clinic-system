<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <PageHeader
            title="Scan Details"
            :description="`${scan.scan_type?.toUpperCase() || 'Loading...'} - ${formatDate(scan.created_at)}`"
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
            <!-- Scan Image -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h2 class="mb-4 text-xl font-semibold">Scan Image</h2>
                <div
                    class="flex items-center justify-center overflow-hidden rounded-lg bg-gray-100"
                >
                    <img
                        v-if="scan.file_path"
                        :src="scan.file_path"
                        :alt="`${scan.scan_type} scan`"
                        class="max-h-96 object-contain"
                    />
                    <div v-else class="py-12 text-gray-500">
                        No scan image available
                    </div>
                </div>
            </div>

            <!-- Scan Information -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h2 class="mb-4 text-xl font-semibold">Scan Information</h2>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-500"
                            >Scan Type</label
                        >
                        <p class="mt-1 text-lg font-semibold capitalize">
                            {{ scan.scan_type }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500"
                            >Upload Date</label
                        >
                        <p class="mt-1">{{ formatDate(scan.created_at) }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500"
                            >Status</label
                        >
                        <div class="mt-1">
                            <StatusBadge :status="scan.status" type="scan" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500"
                            >Reviewed By</label
                        >
                        <p class="mt-1">
                            {{ scan.reviewed_by?.name || 'Pending review' }}
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-500"
                            >Notes</label
                        >
                        <p class="mt-1 text-gray-700">
                            {{ scan.notes || 'No notes' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- AI Analysis Results -->
            <div v-if="analysis" class="rounded-lg bg-white p-6 shadow">
                <h2 class="mb-4 text-xl font-semibold">AI Analysis Results</h2>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500"
                            >Confidence Score</label
                        >
                        <div class="mt-2 flex items-center gap-4">
                            <div
                                class="flex-1 overflow-hidden rounded-full bg-gray-200"
                            >
                                <div
                                    :style="{
                                        width: `${(analysis.confidence || 0) * 100}%`,
                                    }"
                                    class="h-3 bg-blue-600"
                                />
                            </div>
                            <span class="text-lg font-semibold"
                                >{{
                                    ((analysis.confidence || 0) * 100).toFixed(
                                        1,
                                    )
                                }}%</span
                            >
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500"
                            >Analysis Report</label
                        >
                        <p
                            class="mt-2 rounded-lg bg-gray-50 p-4 whitespace-pre-wrap text-gray-700"
                        >
                            {{
                                analysis.report ||
                                'No analysis report available'
                            }}
                        </p>
                    </div>

                    <div
                        class="rounded-lg border border-blue-200 bg-blue-50 p-4 text-sm text-blue-700"
                    >
                        <p>
                            <strong>Note:</strong> AI analysis is for reference
                            only. Please consult your doctor for accurate
                            diagnosis and treatment recommendations.
                        </p>
                    </div>
                </div>

                <!-- Reanalyze Button -->
                <div class="mt-6">
                    <button
                        @click="reanalyzeScan"
                        :disabled="analyzing"
                        class="rounded-lg bg-green-600 px-4 py-2 text-white hover:bg-green-700 disabled:opacity-50"
                    >
                        {{ analyzing ? 'Analyzing...' : 'Reanalyze' }}
                    </button>
                </div>
            </div>

            <!-- No Analysis State -->
            <div
                v-else
                class="rounded-lg border border-yellow-200 bg-yellow-50 p-6"
            >
                <p class="mb-4 text-yellow-700">
                    This scan is pending AI analysis. It will be analyzed
                    automatically.
                </p>
                <button
                    @click="analyzeScan"
                    :disabled="analyzing"
                    class="rounded-lg bg-yellow-600 px-4 py-2 text-white hover:bg-yellow-700 disabled:opacity-50"
                >
                    {{ analyzing ? 'Analyzing...' : 'Analyze Now' }}
                </button>
            </div>

            <!-- Related Appointment -->
            <div
                v-if="scan.appointment_id"
                class="rounded-lg bg-white p-6 shadow"
            >
                <h2 class="mb-4 text-xl font-semibold">Related Appointment</h2>
                <Link
                    :href="`/patient/appointments/${scan.appointment_id}`"
                    class="text-blue-600 hover:underline"
                >
                    View Appointment →
                </Link>
            </div>

            <!-- Download Button -->
            <div class="flex gap-3">
                <button
                    @click="downloadScan"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                >
                    Download Scan
                </button>
                <button
                    @click="deleteScan"
                    class="rounded-lg border border-red-300 px-4 py-2 text-red-600 hover:bg-red-50"
                >
                    Delete
                </button>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import LoadingSpinner from '@/components/LoadingSpinner.vue';
import PageHeader from '@/components/PageHeader.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { useScans } from '@/composables/useScans';
import AppLayout from '@/layouts/AppLayout.vue';
import type { AIAnalysisResult, ScanSubmission } from '@/types';
import { Link } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();
const scansComposable = useScans();

const scanId = ref<number>(parseInt(route.params.id as string));
const loading = ref(false);
const analyzing = ref(false);
const error = ref('');
const analysis = ref<AIAnalysisResult | null>(null);

const scan = computed(
    () => scansComposable.currentScan.value as ScanSubmission,
);

const breadcrumbs = [
    { label: 'Dashboard', href: '/patient/dashboard' },
    { label: 'Scans', href: '/patient/scans' },
    { label: 'Details' },
];

onMounted(async () => {
    loading.value = true;
    try {
        await scansComposable.get(scanId.value);
        await loadAnalysis();
    } catch (err) {
        error.value = 'Failed to load scan';
    } finally {
        loading.value = false;
    }
});

const loadAnalysis = async () => {
    try {
        const result = await scansComposable.getAnalysis(scanId.value);
        analysis.value = result;
    } catch (err) {
        // No analysis yet
    }
};

const analyzeScan = async () => {
    analyzing.value = true;
    try {
        const result = await scansComposable.analyze(scanId.value);
        analysis.value = result;
    } catch (err) {
        error.value = 'Failed to analyze scan';
    } finally {
        analyzing.value = false;
    }
};

const reanalyzeScan = async () => {
    analyzing.value = true;
    try {
        const result = await scansComposable.reanalyze(scanId.value);
        analysis.value = result;
    } catch (err) {
        error.value = 'Failed to reanalyze scan';
    } finally {
        analyzing.value = false;
    }
};

const downloadScan = async () => {
    try {
        const blob = await scansComposable.download(scanId.value);
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `scan-${scanId.value}.jpg`;
        a.click();
    } catch (err) {
        error.value = 'Failed to download scan';
    }
};

const deleteScan = async () => {
    if (confirm('Are you sure you want to delete this scan?')) {
        try {
            loading.value = true;
            await scansComposable.destroy(scanId.value);
            window.location.href = '/patient/scans';
        } catch (err) {
            error.value = 'Failed to delete scan';
        } finally {
            loading.value = false;
        }
    }
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('en-US', {
        weekday: 'short',
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>
