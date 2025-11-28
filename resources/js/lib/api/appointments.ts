/**
 * Appointments API Service
 * Handles appointment CRUD operations and status updates
 */

import { useApi } from '@/composables/useApi';
import {
    type Appointment,
    type CreateAppointmentRequest,
    type PaginatedResponse,
    type UpdateAppointmentRequest,
    AppointmentStatus,
} from '@/types';

const api = useApi();

/**
 * Get all appointments with optional filters and pagination
 */
export async function listAppointments(
    filters?: Record<string, any>,
    page: number = 1,
    perPage: number = 15,
): Promise<PaginatedResponse<Appointment>> {
    const response = await api.getPaginated<Appointment>(
        '/appointments',
        page,
        perPage,
        { params: filters },
    );
    return response;
}

/**
 * Get single appointment by ID
 */
export async function getAppointment(
    id: number | string,
): Promise<Appointment> {
    const response = await api.getById<Appointment>('/appointments', id);
    return response;
}

/**
 * Get appointments for current user (doctor or patient)
 */
export async function getMyAppointments(
    page: number = 1,
    perPage: number = 15,
): Promise<PaginatedResponse<Appointment>> {
    const response = await api.getPaginated<Appointment>(
        '/my-appointments',
        page,
        perPage,
    );
    return response;
}

/**
 * Create new appointment
 */
export async function createAppointment(
    data: CreateAppointmentRequest,
): Promise<Appointment> {
    const response = await api.create<Appointment>('/appointments', data);
    return response;
}

/**
 * Update appointment details
 */
export async function updateAppointment(
    id: number | string,
    data: UpdateAppointmentRequest,
): Promise<Appointment> {
    const response = await api.update<Appointment>('/appointments', id, data);
    return response;
}

/**
 * Update appointment status
 */
export async function updateAppointmentStatus(
    id: number | string,
    status: AppointmentStatus,
): Promise<Appointment> {
    const response = await api.update<Appointment>('/appointments', id, {
        status,
    });
    return response;
}

/**
 * Cancel appointment
 */
export async function cancelAppointment(
    id: number | string,
): Promise<Appointment> {
    return updateAppointmentStatus(id, AppointmentStatus.CANCELLED);
}

/**
 * Mark appointment as completed
 */
export async function completeAppointment(
    id: number | string,
): Promise<Appointment> {
    return updateAppointmentStatus(id, AppointmentStatus.COMPLETED);
}

/**
 * Delete appointment
 */
export async function deleteAppointment(id: number | string): Promise<void> {
    await api.destroy('/appointments', id);
}

/**
 * Get available time slots for a doctor
 */
export async function getAvailableSlots(
    doctorId: number,
    date: string,
): Promise<string[]> {
    const response = await api.get<{ slots: string[] }>(
        '/doctors/{doctorId}/available-slots',
        {
            params: { date },
        },
    );
    return response.slots || [];
}

/**
 * Count doctor's appointments by status
 */
export async function getDoctorAppointmentStats(): Promise<
    Record<string, number>
> {
    const response = await api.get<Record<string, number>>(
        '/doctor-appointments/stats',
    );
    return response;
}

/**
 * Count patient's upcoming appointments
 */
export async function getPatientUpcomingCount(): Promise<number> {
    const response = await api.get<{ count: number }>(
        '/patient-appointments/upcoming-count',
    );
    return response.count || 0;
}
