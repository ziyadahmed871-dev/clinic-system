/**
 * Prescriptions Composable
 * Handles prescription listing, creation, updating, deletion, and status management
 */

import {
    type CreatePrescriptionRequest,
    type Prescription,
    type UpdatePrescriptionRequest,
    PrescriptionStatus,
} from '@/types';
import { computed, ref } from 'vue';
import { useApi } from './useApi';

interface PrescriptionsState {
    prescriptions: Prescription[];
    currentPrescription: Prescription | null;
    isLoading: boolean;
    error: string | null;
    currentPage: number;
    totalPages: number;
    perPage: number;
}

const state = ref<PrescriptionsState>({
    prescriptions: [],
    currentPrescription: null,
    isLoading: false,
    error: null,
    currentPage: 1,
    totalPages: 1,
    perPage: 15,
});

/**
 * List all prescriptions with optional filtering and pagination
 */
async function list(
    filters?: Record<string, any>,
    page: number = 1,
    perPage: number = 15,
) {
    const api = useApi();
    state.value.isLoading = true;
    state.value.error = null;

    try {
        const response = await api.getPaginated<Prescription>(
            '/prescriptions',
            page,
            perPage,
            { params: filters },
        );

        state.value.prescriptions = response.data || [];
        state.value.currentPage = response.meta?.current_page || 1;
        state.value.totalPages = response.meta?.last_page || 1;
        state.value.perPage = perPage;
    } catch (err: any) {
        state.value.error = err.message || 'Failed to load prescriptions';
    } finally {
        state.value.isLoading = false;
    }
}

/**
 * Get single prescription by ID
 */
async function get(id: number | string) {
    const api = useApi();
    state.value.isLoading = true;
    state.value.error = null;

    try {
        const prescription = await api.getById<Prescription>(
            '/prescriptions',
            id,
        );
        state.value.currentPrescription = prescription;
        return prescription;
    } catch (err: any) {
        state.value.error = err.message || 'Failed to load prescription';
    } finally {
        state.value.isLoading = false;
    }
}

/**
 * Create new prescription
 */
async function create(data: CreatePrescriptionRequest) {
    const api = useApi();
    state.value.isLoading = true;
    state.value.error = null;

    try {
        const prescription = await api.create<Prescription>(
            '/prescriptions',
            data,
        );
        state.value.prescriptions.unshift(prescription);
        return prescription;
    } catch (err: any) {
        state.value.error = err.message || 'Failed to create prescription';
        throw err;
    } finally {
        state.value.isLoading = false;
    }
}

/**
 * Update prescription
 */
async function update(id: number | string, data: UpdatePrescriptionRequest) {
    const api = useApi();
    state.value.isLoading = true;
    state.value.error = null;

    try {
        const prescription = await api.update<Prescription>(
            '/prescriptions',
            id,
            data,
        );
        const index = state.value.prescriptions.findIndex(
            (p) => p.id === prescription.id,
        );
        if (index >= 0) {
            state.value.prescriptions[index] = prescription;
        }
        if (state.value.currentPrescription?.id === prescription.id) {
            state.value.currentPrescription = prescription;
        }
        return prescription;
    } catch (err: any) {
        state.value.error = err.message || 'Failed to update prescription';
        throw err;
    } finally {
        state.value.isLoading = false;
    }
}

/**
 * Delete prescription
 */
async function destroy(id: number | string) {
    const api = useApi();
    state.value.isLoading = true;
    state.value.error = null;

    try {
        await api.destroy('/prescriptions', id);
        state.value.prescriptions = state.value.prescriptions.filter(
            (p) => p.id !== id,
        );
        if (state.value.currentPrescription?.id === id) {
            state.value.currentPrescription = null;
        }
    } catch (err: any) {
        state.value.error = err.message || 'Failed to delete prescription';
        throw err;
    } finally {
        state.value.isLoading = false;
    }
}

/**
 * Update prescription status
 */
async function updateStatus(id: number | string, status: PrescriptionStatus) {
    return update(id, { status });
}

/**
 * Clear error state
 */
function clearError() {
    state.value.error = null;
}

/**
 * Use Prescriptions Composable
 */
export function usePrescriptions() {
    return {
        // State
        prescriptions: computed(() => state.value.prescriptions),
        currentPrescription: computed(() => state.value.currentPrescription),
        isLoading: computed(() => state.value.isLoading),
        error: computed(() => state.value.error),
        currentPage: computed(() => state.value.currentPage),
        totalPages: computed(() => state.value.totalPages),
        perPage: computed(() => state.value.perPage),

        // Methods
        list,
        get,
        create,
        update,
        destroy,
        updateStatus,
        clearError,

        // Direct state access
        state,
    };
}
