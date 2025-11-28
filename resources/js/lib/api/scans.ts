/**
 * Scans API Service
 * Handles scan submission, AI analysis retrieval, and management
 */

import { useApi } from '@/composables/useApi';
import {
    type AIAnalysisResult,
    type PaginatedResponse,
    type ScanSubmission,
    ScanSubmissionStatus,
    type UpdateScanRequest,
} from '@/types';

const api = useApi();

/**
 * Get all scans with optional filters and pagination
 */
export async function listScans(
    filters?: Record<string, any>,
    page: number = 1,
    perPage: number = 15,
): Promise<PaginatedResponse<ScanSubmission>> {
    const response = await api.getPaginated<ScanSubmission>(
        '/scans',
        page,
        perPage,
        { params: filters },
    );
    return response;
}

/**
 * Get single scan by ID
 */
export async function getScan(id: number | string): Promise<ScanSubmission> {
    const response = await api.getById<ScanSubmission>('/scans', id);
    return response;
}

/**
 * Get scans for current patient
 */
export async function getMyScans(
    page: number = 1,
    perPage: number = 15,
): Promise<PaginatedResponse<ScanSubmission>> {
    const response = await api.getPaginated<ScanSubmission>(
        '/my-scans',
        page,
        perPage,
    );
    return response;
}

/**
 * Get scans for a specific patient (doctor access)
 */
export async function getPatientScans(
    patientId: number,
    page: number = 1,
    perPage: number = 15,
): Promise<PaginatedResponse<ScanSubmission>> {
    const response = await api.getPaginated<ScanSubmission>(
        `/patients/${patientId}/scans`,
        page,
        perPage,
    );
    return response;
}

/**
 * Upload new scan
 * Uses FormData for multipart file upload with progress tracking
 */
export async function uploadScan(
    file: File,
    scanType: string,
    notes?: string,
    onProgress?: (progress: number) => void,
): Promise<ScanSubmission> {
    const formData = new FormData();
    formData.append('scan_file', file);
    formData.append('scan_type', scanType);
    if (notes) {
        formData.append('notes', notes);
    }

    return new Promise((resolve, reject) => {
        const xhr = new XMLHttpRequest();

        // Track upload progress
        xhr.upload.addEventListener('progress', (e) => {
            if (e.lengthComputable && onProgress) {
                const progress = Math.round((e.loaded / e.total) * 100);
                onProgress(progress);
            }
        });

        xhr.addEventListener('load', () => {
            if (xhr.status >= 200 && xhr.status < 300) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    const scan = response.data || response;
                    resolve(scan);
                } catch (err) {
                    reject(new Error('Failed to parse upload response'));
                }
            } else {
                try {
                    const response = JSON.parse(xhr.responseText);
                    reject(new Error(response.message || 'Upload failed'));
                } catch {
                    reject(new Error('Upload failed'));
                }
            }
        });

        xhr.addEventListener('error', () => {
            reject(new Error('Network error during upload'));
        });

        xhr.addEventListener('abort', () => {
            reject(new Error('Upload cancelled'));
        });

        // Set up headers with auth token
        const { useAuth } = require('@/composables/useAuth');
        const auth = useAuth();
        const token = auth.getToken();
        const headers: Record<string, string> = {
            Accept: 'application/json',
        };
        if (token) {
            headers['Authorization'] = `Bearer ${token}`;
        }
        Object.entries(headers).forEach(([key, value]) => {
            xhr.setRequestHeader(key, value);
        });

        // Send request
        xhr.open('POST', 'http://localhost:8000/api/scans', true);
        xhr.send(formData);
    });
}

/**
 * Get AI analysis result for a scan
 */
export async function getScanAnalysis(
    id: number | string,
): Promise<AIAnalysisResult | null> {
    try {
        const response = await api.get<{ analysis: AIAnalysisResult }>(
            `/scans/${id}/analysis`,
        );
        return response.analysis || null;
    } catch {
        return null;
    }
}

/**
 * Re-analyze scan with AI
 */
export async function reanalyzeScan(
    id: number | string,
): Promise<AIAnalysisResult | null> {
    try {
        const response = await api.post<{ analysis: AIAnalysisResult }>(
            `/scans/${id}/reanalyze`,
            {},
        );
        return response.analysis || null;
    } catch {
        return null;
    }
}

/**
 * Update scan details (notes, status)
 */
export async function updateScan(
    id: number | string,
    data: UpdateScanRequest,
): Promise<ScanSubmission> {
    const response = await api.update<ScanSubmission>('/scans', id, data);
    return response;
}

/**
 * Update scan status
 */
export async function updateScanStatus(
    id: number | string,
    status: ScanSubmissionStatus,
): Promise<ScanSubmission> {
    return updateScan(id, { status });
}

/**
 * Delete scan
 */
export async function deleteScan(id: number | string): Promise<void> {
    await api.destroy('/scans', id);
}

/**
 * Download scan file
 */
export async function downloadScanFile(id: number | string): Promise<Blob> {
    const response = await api.get<Blob>(`/scans/${id}/download`, {
        responseType: 'blob',
    });
    return response;
}

/**
 * Share scan with another doctor
 */
export async function shareScanWithDoctor(
    scanId: number | string,
    doctorId: number,
): Promise<void> {
    await api.post(`/scans/${scanId}/share`, { doctor_id: doctorId });
}

/**
 * Get scan analysis confidence threshold
 */
export async function getScanConfidenceThreshold(): Promise<number> {
    const response = await api.get<{ threshold: number }>(
        '/scans/settings/confidence-threshold',
    );
    return response.threshold || 0.8;
}
