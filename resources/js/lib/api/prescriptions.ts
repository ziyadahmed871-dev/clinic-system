/**
 * Prescriptions API Service
 * Handles prescription CRUD operations and medication management
 */

import { useApi } from '@/composables/useApi';
import {
    type CreatePrescriptionRequest,
    type PaginatedResponse,
    type Prescription,
    type UpdatePrescriptionRequest,
    PrescriptionStatus,
} from '@/types';

const api = useApi();

/**
 * Get all prescriptions with optional filters and pagination
 */
export async function listPrescriptions(
    filters?: Record<string, any>,
    page: number = 1,
    perPage: number = 15,
): Promise<PaginatedResponse<Prescription>> {
    const response = await api.getPaginated<Prescription>(
        '/prescriptions',
        page,
        perPage,
        { params: filters },
    );
    return response;
}

/**
 * Get single prescription by ID
 */
export async function getPrescription(
    id: number | string,
): Promise<Prescription> {
    const response = await api.getById<Prescription>('/prescriptions', id);
    return response;
}

/**
 * Get prescriptions for current user (doctor or patient)
 */
export async function getMyPrescriptions(
    page: number = 1,
    perPage: number = 15,
): Promise<PaginatedResponse<Prescription>> {
    const response = await api.getPaginated<Prescription>(
        '/my-prescriptions',
        page,
        perPage,
    );
    return response;
}

/**
 * Get prescriptions for a specific appointment
 */
export async function getAppointmentPrescriptions(
    appointmentId: number,
): Promise<Prescription[]> {
    const response = await api.get<Prescription[]>(
        `/appointments/${appointmentId}/prescriptions`,
    );
    return response;
}

/**
 * Create new prescription
 */
export async function createPrescription(
    data: CreatePrescriptionRequest,
): Promise<Prescription> {
    const response = await api.create<Prescription>('/prescriptions', data);
    return response;
}

/**
 * Update prescription details
 */
export async function updatePrescription(
    id: number | string,
    data: UpdatePrescriptionRequest,
): Promise<Prescription> {
    const response = await api.update<Prescription>('/prescriptions', id, data);
    return response;
}

/**
 * Update prescription status
 */
export async function updatePrescriptionStatus(
    id: number | string,
    status: PrescriptionStatus,
): Promise<Prescription> {
    const response = await api.update<Prescription>('/prescriptions', id, {
        status,
    });
    return response;
}

/**
 * Complete prescription
 */
export async function completePrescription(
    id: number | string,
): Promise<Prescription> {
    return updatePrescriptionStatus(id, PrescriptionStatus.COMPLETED);
}

/**
 * Cancel prescription
 */
export async function cancelPrescription(
    id: number | string,
): Promise<Prescription> {
    return updatePrescriptionStatus(id, PrescriptionStatus.CANCELLED);
}

/**
 * Delete prescription
 */
export async function deletePrescription(id: number | string): Promise<void> {
    await api.destroy('/prescriptions', id);
}

/**
 * Get active prescriptions for a patient
 */
export async function getActivePrescriptions(
    patientId: number,
): Promise<Prescription[]> {
    const response = await api.get<Prescription[]>(
        `/patients/${patientId}/prescriptions/active`,
    );
    return response;
}

/**
 * Add medication to prescription
 */
export async function addMedication(
    prescriptionId: number | string,
    medication: any,
): Promise<Prescription> {
    const response = await api.patch<Prescription>(
        `/prescriptions/${prescriptionId}/medications`,
        { medication },
    );
    return response;
}

/**
 * Remove medication from prescription
 */
export async function removeMedication(
    prescriptionId: number | string,
    medicationIndex: number,
): Promise<Prescription> {
    const response = await api.patch<Prescription>(
        `/prescriptions/${prescriptionId}/medications/${medicationIndex}`,
        {},
    );
    return response;
}

/**
 * Export prescription as PDF
 */
export async function exportPrescriptionPDF(
    id: number | string,
): Promise<Blob> {
    const response = await api.get<Blob>(`/prescriptions/${id}/export/pdf`, {
        responseType: 'blob',
    });
    return response;
}
