<template>
    <div
        class="overflow-hidden rounded-lg bg-white shadow transition-shadow hover:shadow-lg"
    >
        <div class="relative aspect-video overflow-hidden bg-gray-100">
            <img
                v-if="scan.scan_file_path"
                :src="getImageUrl(scan.scan_file_path)"
                :alt="scan.scan_type"
                class="h-full w-full object-cover"
            />
            <div v-else class="flex h-full items-center justify-center">
                <PhotoIcon class="h-12 w-12 text-gray-400" />
            </div>
        </div>

        <div class="border-b border-gray-200 p-4">
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900 capitalize">
                        {{ scan.scan_type.replace(/_|-/g, ' ') }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ formatDate(scan.created_at) }}
                    </p>
                </div>
                <StatusBadge :status="scan.status" type="scan" />
            </div>
        </div>

        <div class="space-y-3 p-4">
            <div
                v-if="scan.ai_confidence"
                class="flex items-center justify-between rounded-md bg-gray-50 p-3"
            >
                <span class="text-sm font-medium text-gray-700"
                    >AI Confidence</span
                >
                <div class="flex items-center gap-2">
                    <div class="h-2 w-24 rounded-full bg-gray-200">
                        <div
                            class="h-2 rounded-full bg-blue-600"
                            :style="{ width: `${scan.ai_confidence * 100}%` }"
                        ></div>
                    </div>
                    <span class="text-sm font-medium text-gray-900"
                        >{{ Math.round(scan.ai_confidence * 100) }}%</span
                    >
                </div>
            </div>

            <div
                v-if="scan.ai_analysis_result"
                class="rounded-md border border-blue-200 bg-blue-50 p-3"
            >
                <p class="text-sm font-medium text-blue-900">
                    AI Analysis Available
                </p>
                <p class="mt-1 text-xs text-blue-700">
                    Click "View Analysis" to see detailed findings
                </p>
            </div>

            <div
                v-if="scan.notes"
                class="rounded-md border border-gray-200 bg-gray-50 p-3"
            >
                <p class="text-xs font-medium text-gray-600">NOTES</p>
                <p class="mt-1 text-sm text-gray-700">{{ scan.notes }}</p>
            </div>
        </div>

        <div class="flex gap-2 border-t border-gray-200 bg-gray-50 px-4 py-3">
            <button
                @click="$emit('view')"
                type="button"
                class="flex-1 rounded-md px-3 py-2 text-sm font-medium text-blue-600 transition-colors hover:bg-blue-50"
            >
                View Details
            </button>
            <button
                v-if="scan.ai_analysis_result"
                @click="$emit('analyze')"
                type="button"
                class="flex-1 rounded-md px-3 py-2 text-sm font-medium text-purple-600 transition-colors hover:bg-purple-50"
            >
                View Analysis
            </button>
            <button
                @click="$emit('delete')"
                type="button"
                class="flex-1 rounded-md px-3 py-2 text-sm font-medium text-red-600 transition-colors hover:bg-red-50"
            >
                Delete
            </button>
        </div>
    </div>
</template>

<script setup lang="ts">
import { type ScanSubmission } from '@/types';
import { PhotoIcon } from '@heroicons/vue/24/outline';
import StatusBadge from './StatusBadge.vue';

interface Props {
    scan: ScanSubmission;
}

interface Emits {
    view: [];
    analyze: [];
    delete: [];
}

defineProps<Props>();
defineEmits<Emits>();

const formatDate = (dateString: string): string => {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

const getImageUrl = (path: string): string => {
    return `http://localhost:8000/storage/${path}`;
};
</script>
