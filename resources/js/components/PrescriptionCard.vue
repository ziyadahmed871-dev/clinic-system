<template>
    <div class="rounded-lg bg-white shadow transition-shadow hover:shadow-lg">
        <div class="border-b border-gray-200 p-4">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0 flex-1">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Prescription from Dr.
                        {{ prescription.doctor?.name || 'Unknown' }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ formatDate(prescription.created_at) }}
                    </p>
                </div>
                <StatusBadge
                    :status="prescription.status"
                    type="prescription"
                />
            </div>
        </div>

        <div class="p-4">
            <div class="space-y-3">
                <h4 class="font-medium text-gray-900">Medications</h4>
                <div class="space-y-2">
                    <div
                        v-for="(medication, index) in prescription.medications"
                        :key="index"
                        class="rounded-md border border-gray-200 bg-gray-50 p-3"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0 flex-1">
                                <p class="font-medium text-gray-900">
                                    {{ medication.name }}
                                </p>
                                <p class="text-sm text-gray-600">
                                    {{ medication.dosage }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ medication.frequency }} for
                                    {{ medication.duration }}
                                </p>
                                <p
                                    v-if="medication.instructions"
                                    class="mt-1 text-xs text-gray-600 italic"
                                >
                                    {{ medication.instructions }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div
                v-if="prescription.notes"
                class="mt-4 rounded-md border border-blue-200 bg-blue-50 p-3"
            >
                <p class="text-sm font-medium text-blue-900">Notes:</p>
                <p class="mt-1 text-sm text-blue-800">
                    {{ prescription.notes }}
                </p>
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
                @click="$emit('edit')"
                type="button"
                class="flex-1 rounded-md px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100"
            >
                Edit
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
import { type Prescription } from '@/types';
import StatusBadge from './StatusBadge.vue';

interface Props {
    prescription: Prescription;
}

interface Emits {
    view: [];
    edit: [];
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
</script>
