/**
 * Generic API Request Composable
 * Handles all HTTP requests with automatic authentication, error handling, and type safety
 * Provides shortcuts for GET, POST, PUT, PATCH, DELETE and CRUD convenience methods
 */

import {
    type PaginatedResponse,
    ApiException as ApiExceptionClass,
} from '@/types';
import { computed, ref } from 'vue';
import { useAuth } from './useAuth';

// Shared state for all API requests
const isLoading = ref(false);
const error = ref<string | null>(null);

interface RequestConfig {
    headers?: Record<string, string>;
    params?: Record<string, any>;
    timeout?: number;
    responseType?: 'json' | 'blob' | 'text';
}

interface FullRequestConfig extends RequestConfig {
    method: string;
    body?: any;
}

/**
 * Build headers with authentication and content type
 */
function buildHeaders(config?: RequestConfig): Record<string, string> {
    const auth = useAuth();
    const headers: Record<string, string> = {
        'Content-Type': 'application/json',
        Accept: 'application/json',
    };

    // Add custom headers from config
    if (config?.headers) {
        Object.assign(headers, config.headers);
    }

    // Add authorization token if available
    const token = auth.getToken();
    if (token) {
        headers['Authorization'] = `Bearer ${token}`;
    }

    return headers;
}

/**
 * Build query string from params object
 */
function buildQueryString(params?: Record<string, any>): string {
    if (!params) return '';

    const queryParts: string[] = [];
    for (const [key, value] of Object.entries(params)) {
        if (value === null || value === undefined) continue;

        if (Array.isArray(value)) {
            value.forEach((v) => {
                queryParts.push(
                    `${encodeURIComponent(key)}[]=${encodeURIComponent(v)}`,
                );
            });
        } else {
            queryParts.push(
                `${encodeURIComponent(key)}=${encodeURIComponent(value)}`,
            );
        }
    }

    return queryParts.length > 0 ? '?' + queryParts.join('&') : '';
}

/**
 * Parse error response and extract message
 */
function parseError(response: Response, data: any): string {
    if (data?.message) return data.message;
    if (data?.error) return data.error;
    if (data?.errors && typeof data.errors === 'object') {
        // Extract first error from validation errors
        const firstError = Object.values(data.errors)[0] as string[];
        if (firstError && firstError[0]) return firstError[0];
    }
    return response.statusText || 'An error occurred';
}

/**
 * Handle API error response
 */
function handleError(response: Response, data: any) {
    const errorMessage = parseError(response, data);
    error.value = errorMessage;

    // Check for 401 unauthorized
    if (response.status === 401) {
        const auth = useAuth();
        auth.clearAuth();
    }

    throw new ApiExceptionClass(errorMessage, response.status, data?.errors);
}

/**
 * Clear error state
 */
function clearError() {
    error.value = null;
}

/**
 * Core generic request function
 * Handles all HTTP methods with proper error handling and type safety
 */
async function request<T = any>(
    url: string,
    config: FullRequestConfig & { method: string },
): Promise<T> {
    isLoading.value = true;
    error.value = null;

    try {
        const auth = useAuth();
        const baseUrl = 'http://localhost:8000';

        // Build full URL
        let fullUrl = url.startsWith('/') ? url : `/${url}`;
        if (!fullUrl.startsWith('/api')) {
            fullUrl = `/api${fullUrl}`;
        }
        fullUrl = baseUrl + fullUrl;

        // Add query parameters
        const queryString = buildQueryString(config.params);
        fullUrl += queryString;

        // Build request options
        const requestOptions: RequestInit = {
            method: config.method,
            headers: buildHeaders(config),
        };

        // Add body for non-GET requests
        if (config.method !== 'GET' && config.body) {
            requestOptions.body = JSON.stringify(config.body);
        }

        // Add timeout with AbortController
        const controller = new AbortController();
        const timeoutMs = config.timeout || 30000;
        const timeoutId = setTimeout(() => controller.abort(), timeoutMs);
        requestOptions.signal = controller.signal;

        // Execute request
        const response = await fetch(fullUrl, requestOptions);
        clearTimeout(timeoutId);

        // Parse response
        let data: any = {};
        const contentType = response.headers.get('content-type');

        if (contentType?.includes('application/json')) {
            data = await response.json();
        } else if (config.responseType === 'blob') {
            data = await response.blob();
        } else {
            data = await response.text();
        }

        // Handle error responses
        if (!response.ok) {
            handleError(response, data);
        }

        // Extract data from API response envelope
        const result = data?.data || data;
        isLoading.value = false;
        return result as T;
    } catch (err: any) {
        isLoading.value = false;

        // Handle timeout
        if (err.name === 'AbortError') {
            error.value = 'Request timeout';
            throw new ApiExceptionClass('Request timeout', 408);
        }

        // Re-throw if already ApiException
        if (err instanceof ApiExceptionClass) {
            throw err;
        }

        // Handle network errors
        error.value = err.message || 'Network error';
        throw new ApiExceptionClass(error.value, 0);
    }
}

/**
 * GET request
 */
async function get<T = any>(url: string, config?: RequestConfig): Promise<T> {
    return request<T>(url, {
        ...config,
        method: 'GET',
    });
}

/**
 * POST request
 */
async function post<T = any>(
    url: string,
    body?: any,
    config?: RequestConfig,
): Promise<T> {
    return request<T>(url, {
        ...config,
        method: 'POST',
        body,
    });
}

/**
 * PUT request
 */
async function put<T = any>(
    url: string,
    body?: any,
    config?: RequestConfig,
): Promise<T> {
    return request<T>(url, {
        ...config,
        method: 'PUT',
        body,
    });
}

/**
 * PATCH request
 */
async function patch<T = any>(
    url: string,
    body?: any,
    config?: RequestConfig,
): Promise<T> {
    return request<T>(url, {
        ...config,
        method: 'PATCH',
        body,
    });
}

/**
 * DELETE request
 */
async function destroy<T = any>(
    url: string,
    config?: RequestConfig,
): Promise<T> {
    return request<T>(url, {
        ...config,
        method: 'DELETE',
    });
}

/**
 * GET paginated response with pagination parameters
 */
async function getPaginated<T = any>(
    url: string,
    page: number = 1,
    perPage: number = 15,
    config?: RequestConfig,
): Promise<PaginatedResponse<T>> {
    return get<PaginatedResponse<T>>(url, {
        ...config,
        params: {
            ...config?.params,
            page,
            per_page: perPage,
        },
    });
}

/**
 * GET single resource by ID
 */
async function getById<T = any>(url: string, id: string | number): Promise<T> {
    return get<T>(`${url}/${id}`);
}

/**
 * CREATE (POST) resource
 */
async function create<T = any>(
    url: string,
    data: any,
    config?: RequestConfig,
): Promise<T> {
    return post<T>(url, data, config);
}

/**
 * UPDATE (PATCH) resource by ID
 */
async function update<T = any>(
    url: string,
    id: string | number,
    data: any,
    config?: RequestConfig,
): Promise<T> {
    return patch<T>(`${url}/${id}`, data, config);
}

/**
 * DELETE resource by ID
 */
async function deleteResource<T = any>(
    url: string,
    id: string | number,
    config?: RequestConfig,
): Promise<T> {
    return destroy<T>(`${url}/${id}`, config);
}

/**
 * Use API Composable
 * Provides generic HTTP methods and CRUD operations with automatic authentication
 */
export function useApi() {
    return {
        // State
        isLoading: computed(() => isLoading.value),
        error: computed(() => error.value),

        // Core request method
        request,

        // HTTP verb shortcuts
        get,
        post,
        put,
        patch,
        delete: destroy,

        // CRUD convenience methods
        getPaginated,
        getById,
        create,
        update,
        destroy: deleteResource,

        // State management
        clearError,
    };
}
