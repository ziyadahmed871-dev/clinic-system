<template>
    <div
        :class="[
            'inline-flex items-center rounded-full px-3 py-1 text-sm font-medium',
            statusClasses,
        ]"
    >
        <span>{{ label }}</span>
    </div>
</template>

<script setup lang="ts">
import {
    AppointmentStatus,
    PrescriptionStatus,
    ScanSubmissionStatus,
} from '@/types';
import { computed } from 'vue';

interface Props {
    status: string;
    type?: 'appointment' | 'prescription' | 'scan';
}

const props = withDefaults(defineProps<Props>(), {
    type: 'appointment',
});

const statusClasses = computed(() => {
    const baseClasses: Record<string, string> = {
        // Appointment statuses
        [AppointmentStatus.SCHEDULED]: 'bg-blue-100 text-blue-800',
        [AppointmentStatus.COMPLETED]: 'bg-green-100 text-green-800',
        [AppointmentStatus.CANCELLED]: 'bg-red-100 text-red-800',
        'no-show': 'bg-yellow-100 text-yellow-800',
        // Prescription statuses
        [PrescriptionStatus.ACTIVE]: 'bg-blue-100 text-blue-800',
        [PrescriptionStatus.COMPLETED]: 'bg-green-100 text-green-800',
        [PrescriptionStatus.CANCELLED]: 'bg-red-100 text-red-800',
        // Scan statuses
        [ScanSubmissionStatus.PENDING]: 'bg-gray-100 text-gray-800',
        [ScanSubmissionStatus.PROCESSING]: 'bg-yellow-100 text-yellow-800',
        [ScanSubmissionStatus.COMPLETED]: 'bg-green-100 text-green-800',
        [ScanSubmissionStatus.FAILED]: 'bg-red-100 text-red-800',
    };

    return baseClasses[props.status] || 'bg-gray-100 text-gray-800';
});

const label = computed(() => {
    return props.status
        .replace(/[-_]/g, ' ')
        .replace(/\b\w/g, (l) => l.toUpperCase());
});
</script>
