/**
 * Appointments Composable
 * Handles appointment listing, creation, updating, deletion, and status management
 */

import {
    type Appointment,
    type CreateAppointmentRequest,
    type UpdateAppointmentRequest,
    AppointmentStatus,
} from '@/types';
import { computed, ref } from 'vue';
import { useApi } from './useApi';

interface AppointmentsState {
    appointments: Appointment[];
    currentAppointment: Appointment | null;
    isLoading: boolean;
    error: string | null;
    currentPage: number;
    totalPages: number;
    perPage: number;
}

const state = ref<AppointmentsState>({
    appointments: [],
    currentAppointment: null,
    isLoading: false,
    error: null,
    currentPage: 1,
    totalPages: 1,
    perPage: 15,
});

/**
 * List all appointments with optional filtering and pagination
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
        const response = await api.getPaginated<Appointment>(
            '/appointments',
            page,
            perPage,
            { params: filters },
        );

        state.value.appointments = response.data || [];
        state.value.currentPage = response.meta?.current_page || 1;
        state.value.totalPages = response.meta?.last_page || 1;
        state.value.perPage = perPage;
    } catch (err: any) {
        state.value.error = err.message || 'Failed to load appointments';
    } finally {
        state.value.isLoading = false;
    }
}

/**
 * Get single appointment by ID
 */
async function get(id: number | string) {
    const api = useApi();
    state.value.isLoading = true;
    state.value.error = null;

    try {
        const appointment = await api.getById<Appointment>('/appointments', id);
        state.value.currentAppointment = appointment;
        return appointment;
    } catch (err: any) {
        state.value.error = err.message || 'Failed to load appointment';
    } finally {
        state.value.isLoading = false;
    }
}

/**
 * Create new appointment
 */
async function create(data: CreateAppointmentRequest) {
    const api = useApi();
    state.value.isLoading = true;
    state.value.error = null;

    try {
        const appointment = await api.create<Appointment>(
            '/appointments',
            data,
        );
        state.value.appointments.unshift(appointment);
        return appointment;
    } catch (err: any) {
        state.value.error = err.message || 'Failed to create appointment';
        throw err;
    } finally {
        state.value.isLoading = false;
    }
}

/**
 * Update appointment
 */
async function update(id: number | string, data: UpdateAppointmentRequest) {
    const api = useApi();
    state.value.isLoading = true;
    state.value.error = null;

    try {
        const appointment = await api.update<Appointment>(
            '/appointments',
            id,
            data,
        );
        const index = state.value.appointments.findIndex(
            (a) => a.id === appointment.id,
        );
        if (index >= 0) {
            state.value.appointments[index] = appointment;
        }
        if (state.value.currentAppointment?.id === appointment.id) {
            state.value.currentAppointment = appointment;
        }
        return appointment;
    } catch (err: any) {
        state.value.error = err.message || 'Failed to update appointment';
        throw err;
    } finally {
        state.value.isLoading = false;
    }
}

/**
 * Delete appointment
 */
async function destroy(id: number | string) {
    const api = useApi();
    state.value.isLoading = true;
    state.value.error = null;

    try {
        await api.destroy('/appointments', id);
        state.value.appointments = state.value.appointments.filter(
            (a) => a.id !== id,
        );
        if (state.value.currentAppointment?.id === id) {
            state.value.currentAppointment = null;
        }
    } catch (err: any) {
        state.value.error = err.message || 'Failed to delete appointment';
        throw err;
    } finally {
        state.value.isLoading = false;
    }
}

/**
 * Update appointment status
 */
async function updateStatus(id: number | string, status: AppointmentStatus) {
    return update(id, { status });
}

/**
 * Clear error state
 */
function clearError() {
    state.value.error = null;
}

/**
 * Use Appointments Composable
 */
export function useAppointments() {
    return {
        // State
        appointments: computed(() => state.value.appointments),
        currentAppointment: computed(() => state.value.currentAppointment),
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
