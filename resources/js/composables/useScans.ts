/**
 * Scans Composable
 * Handles scan submission listing, uploading, retrieving AI analysis results, and deletion
 */

import {
    type AIAnalysisResult,
    type ScanSubmission,
    type UpdateScanRequest,
} from '@/types';
import { computed, ref } from 'vue';
import { useApi } from './useApi';

interface ScansState {
    scans: ScanSubmission[];
    currentScan: ScanSubmission | null;
    isLoading: boolean;
    uploadProgress: number;
    error: string | null;
    currentPage: number;
    totalPages: number;
    perPage: number;
}

const state = ref<ScansState>({
    scans: [],
    currentScan: null,
    isLoading: false,
    uploadProgress: 0,
    error: null,
    currentPage: 1,
    totalPages: 1,
    perPage: 15,
});

/**
 * List all scans with optional filtering and pagination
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
        const response = await api.getPaginated<ScanSubmission>(
            '/scans',
            page,
            perPage,
            { params: filters },
        );

        state.value.scans = response.data || [];
        state.value.currentPage = response.meta?.current_page || 1;
        state.value.totalPages = response.meta?.last_page || 1;
        state.value.perPage = perPage;
    } catch (err: any) {
        state.value.error = err.message || 'Failed to load scans';
    } finally {
        state.value.isLoading = false;
    }
}

/**
 * Get single scan by ID
 */
async function get(id: number | string) {
    const api = useApi();
    state.value.isLoading = true;
    state.value.error = null;

    try {
        const scan = await api.getById<ScanSubmission>('/scans', id);
        state.value.currentScan = scan;
        return scan;
    } catch (err: any) {
        state.value.error = err.message || 'Failed to load scan';
    } finally {
        state.value.isLoading = false;
    }
}

/**
 * Upload new scan with progress tracking
 * Uses FormData to support file upload
 */
async function upload(file: File, scanType: string, notes?: string) {
    state.value.isLoading = true;
    state.value.uploadProgress = 0;
    state.value.error = null;

    try {
        // Create FormData for multipart file upload
        const formData = new FormData();
        formData.append('scan_file', file);
        formData.append('scan_type', scanType);
        if (notes) {
            formData.append('notes', notes);
        }

        // Use XMLHttpRequest for progress tracking
        return new Promise<ScanSubmission>((resolve, reject) => {
            const xhr = new XMLHttpRequest();

            // Track upload progress
            xhr.upload.addEventListener('progress', (e) => {
                if (e.lengthComputable) {
                    state.value.uploadProgress = Math.round(
                        (e.loaded / e.total) * 100,
                    );
                }
            });

            xhr.addEventListener('load', async () => {
                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        const scan = response.data || response;
                        state.value.scans.unshift(scan);
                        state.value.uploadProgress = 100;
                        state.value.isLoading = false;
                        resolve(scan);
                    } catch (err: any) {
                        state.value.error = 'Failed to parse upload response';
                        state.value.isLoading = false;
                        reject(new Error(state.value.error));
                    }
                } else {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        state.value.error = response.message || 'Upload failed';
                    } catch {
                        state.value.error = 'Upload failed';
                    }
                    state.value.isLoading = false;
                    reject(new Error(state.value.error));
                }
            });

            xhr.addEventListener('error', () => {
                state.value.error = 'Network error during upload';
                state.value.isLoading = false;
                reject(new Error(state.value.error));
            });

            xhr.addEventListener('abort', () => {
                state.value.error = 'Upload cancelled';
                state.value.isLoading = false;
                reject(new Error(state.value.error));
            });

            // Set up request headers
            const auth = useApi();
            const token =
                new (require('../composables/useAuth').useAuth)().getToken();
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
            xhr.open('POST', `http://localhost:8000/api/scans`, true);
            xhr.send(formData);
        });
    } catch (err: any) {
        state.value.error = err.message || 'Failed to upload scan';
        state.value.isLoading = false;
        throw err;
    }
}

/**
 * Get AI analysis result for a scan
 */
async function getAnalysis(
    id: number | string,
): Promise<AIAnalysisResult | null> {
    const api = useApi();
    state.value.isLoading = true;
    state.value.error = null;

    try {
        const response = await api.get<{ analysis: AIAnalysisResult }>(
            `/scans/${id}/analysis`,
        );
        return response.analysis || null;
    } catch (err: any) {
        state.value.error = err.message || 'Failed to load analysis';
        return null;
    } finally {
        state.value.isLoading = false;
    }
}

/**
 * Update scan (notes, status, etc.)
 */
async function update(id: number | string, data: UpdateScanRequest) {
    const api = useApi();
    state.value.isLoading = true;
    state.value.error = null;

    try {
        const scan = await api.update<ScanSubmission>('/scans', id, data);
        const index = state.value.scans.findIndex((s) => s.id === scan.id);
        if (index >= 0) {
            state.value.scans[index] = scan;
        }
        if (state.value.currentScan?.id === scan.id) {
            state.value.currentScan = scan;
        }
        return scan;
    } catch (err: any) {
        state.value.error = err.message || 'Failed to update scan';
        throw err;
    } finally {
        state.value.isLoading = false;
    }
}

/**
 * Delete scan
 */
async function destroy(id: number | string) {
    const api = useApi();
    state.value.isLoading = true;
    state.value.error = null;

    try {
        await api.destroy('/scans', id);
        state.value.scans = state.value.scans.filter((s) => s.id !== id);
        if (state.value.currentScan?.id === id) {
            state.value.currentScan = null;
        }
    } catch (err: any) {
        state.value.error = err.message || 'Failed to delete scan';
        throw err;
    } finally {
        state.value.isLoading = false;
    }
}

/**
 * Clear error state
 */
function clearError() {
    state.value.error = null;
}

/**
 * Reset upload progress
 */
function resetProgress() {
    state.value.uploadProgress = 0;
}

/**
 * Use Scans Composable
 */
export function useScans() {
    return {
        // State
        scans: computed(() => state.value.scans),
        currentScan: computed(() => state.value.currentScan),
        isLoading: computed(() => state.value.isLoading),
        uploadProgress: computed(() => state.value.uploadProgress),
        error: computed(() => state.value.error),
        currentPage: computed(() => state.value.currentPage),
        totalPages: computed(() => state.value.totalPages),
        perPage: computed(() => state.value.perPage),

        // Methods
        list,
        get,
        upload,
        getAnalysis,
        update,
        destroy,
        clearError,
        resetProgress,

        // Direct state access
        state,
    };
}
