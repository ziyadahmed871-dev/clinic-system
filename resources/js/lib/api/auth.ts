/**
 * Authentication API Service
 * Handles login, registration, logout, and profile retrieval
 */

import { useApi } from '@/composables/useApi';
import { type AuthResponse, type LoginCredentials, type User } from '@/types';

const api = useApi();

/**
 * Login with email and password
 * This is handled by Inertia's useForm, but provided here for API-based auth
 */
export async function login(
    credentials: LoginCredentials,
): Promise<AuthResponse> {
    const response = await api.post<AuthResponse>('/auth/login', credentials);
    return response;
}

/**
 * Register a new doctor account
 */
export async function registerDoctor(data: any): Promise<AuthResponse> {
    const response = await api.post<AuthResponse>(
        '/auth/register/doctor',
        data,
    );
    return response;
}

/**
 * Register a new patient account
 */
export async function registerPatient(data: any): Promise<AuthResponse> {
    const response = await api.post<AuthResponse>(
        '/auth/register/patient',
        data,
    );
    return response;
}

/**
 * Logout current user
 * This is handled by Inertia's useForm, but provided here for API-based logout
 */
export async function logout(): Promise<void> {
    await api.post('/auth/logout', {});
}

/**
 * Get current user profile
 */
export async function getProfile(): Promise<User> {
    const response = await api.get<User>('/auth/profile');
    return response;
}

/**
 * Update current user profile
 */
export async function updateProfile(data: Partial<User>): Promise<User> {
    const response = await api.patch<User>('/auth/profile', data);
    return response;
}

/**
 * Verify email with token
 */
export async function verifyEmail(token: string): Promise<void> {
    await api.post('/auth/verify-email', { token });
}

/**
 * Resend verification email
 */
export async function resendVerificationEmail(): Promise<void> {
    await api.post('/auth/resend-verification-email', {});
}

/**
 * Request password reset link
 */
export async function requestPasswordReset(email: string): Promise<void> {
    await api.post('/auth/forgot-password', { email });
}

/**
 * Reset password with token
 */
export async function resetPassword(
    token: string,
    email: string,
    password: string,
    passwordConfirmation: string,
): Promise<void> {
    await api.post('/auth/reset-password', {
        token,
        email,
        password,
        password_confirmation: passwordConfirmation,
    });
}
