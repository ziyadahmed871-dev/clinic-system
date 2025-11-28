<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold">Medications</h3>
            <button
                @click="addMedication"
                class="rounded-lg bg-blue-600 px-3 py-1 text-sm text-white hover:bg-blue-700"
            >
                + Add Medication
            </button>
        </div>

        <div v-if="medications.length === 0" class="text-gray-500">
            No medications added yet
        </div>

        <div v-else class="space-y-4">
            <div
                v-for="(med, idx) in medications"
                :key="idx"
                class="rounded-lg border border-gray-200 p-4"
            >
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700"
                            >Medicine Name</label
                        >
                        <input
                            v-model="med.name"
                            type="text"
                            placeholder="e.g., Amoxicillin"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700"
                            >Dosage</label
                        >
                        <input
                            v-model="med.dosage"
                            type="text"
                            placeholder="e.g., 500mg"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700"
                            >Frequency</label
                        >
                        <select
                            v-model="med.frequency"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                            <option value="">Select...</option>
                            <option value="once-daily">Once Daily</option>
                            <option value="twice-daily">Twice Daily</option>
                            <option value="three-times-daily">
                                Three Times Daily
                            </option>
                            <option value="every-4-hours">Every 4 Hours</option>
                            <option value="as-needed">As Needed</option>
                        </select>
                    </div>

                    <div class="md:col-span-3">
                        <label class="block text-sm font-medium text-gray-700"
                            >Instructions</label
                        >
                        <textarea
                            v-model="med.instructions"
                            placeholder="e.g., Take with food, avoid dairy..."
                            rows="2"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        />
                    </div>

                    <div class="flex items-end gap-2">
                        <button
                            @click="removeMedication(idx)"
                            class="rounded-lg bg-red-600 px-3 py-2 text-white hover:bg-red-700"
                        >
                            Remove
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { defineEmits, defineProps } from 'vue';

interface Medication {
    name: string;
    dosage: string;
    frequency: string;
    instructions: string;
}

const props = defineProps<{
    medications: Medication[];
}>();

const emit = defineEmits<{
    update: [medications: Medication[]];
}>();

const addMedication = () => {
    const updated = [
        ...props.medications,
        {
            name: '',
            dosage: '',
            frequency: '',
            instructions: '',
        },
    ];
    emit('update', updated);
};

const removeMedication = (idx: number) => {
    const updated = props.medications.filter((_, i) => i !== idx);
    emit('update', updated);
};
</script>
