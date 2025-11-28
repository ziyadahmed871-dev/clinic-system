/**
 * Authentication Composable
 * Centralized state management for authentication, including login, logout, registration,
 * token management, and user role detection. Integrates with Inertia.js for form handling.
 */

import {
    type AuthState,
    type Doctor,
    type LoginCredentials,
    type Patient,
    type RegisterCredentials,
    type User,
    UserRole,
} from '@/types';
import { useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

// Create a shared auth state ref
const authState = ref<AuthState>({
    user: null,
    role: null,
    token: null,
    isAuthenticated: false,
    isLoading: false,
    error: null,
});

/**
 * Detect the user role based on properties
 * - Doctor: has specialization and license_number properties
 * - Patient: has date_of_birth and medical_history properties
 */
function detectUserRole(user: User): UserRole {
    if ('specialization' in user && 'license_number' in user) {
        return UserRole.DOCTOR;
    }
    if ('date_of_birth' in user && 'medical_history' in user) {
        return UserRole.PATIENT;
    }
    return UserRole.ADMIN;
}

/**
 * Initialize authentication from page props
 * Called when app first loads with user data from Laravel
 */
function initializeAuth(auth?: { user: User; token?: string }) {
    if (auth?.user) {
        authState.value.user = auth.user;
        authState.value.role = detectUserRole(auth.user);
        authState.value.isAuthenticated = true;

        if (auth.token) {
            setToken(auth.token);
        } else {
            // Try to retrieve token from localStorage
            const storedToken = localStorage.getItem('auth_token');
            if (storedToken) {
                authState.value.token = storedToken;
            }
        }
    }
}

/**
 * Clear all authentication state and remove stored token
 */
function clearAuth() {
    authState.value.user = null;
    authState.value.role = null;
    authState.value.token = null;
    authState.value.isAuthenticated = false;
    authState.value.isLoading = false;
    authState.value.error = null;
    localStorage.removeItem('auth_token');
}

/**
 * Store authentication token in both state and localStorage
 */
function setToken(token: string) {
    authState.value.token = token;
    localStorage.setItem('auth_token', token);
}

/**
 * Retrieve authentication token from state or localStorage
 */
function getToken(): string | null {
    if (authState.value.token) {
        return authState.value.token;
    }
    const storedToken = localStorage.getItem('auth_token');
    if (storedToken) {
        authState.value.token = storedToken;
        return storedToken;
    }
    return null;
}

/**
 * Check if a valid token exists
 */
function hasValidToken(): boolean {
    return !!getToken();
}

/**
 * Login function using Inertia form
 * Handles both session-based (Fortify) and API token authentication
 */
function login(credentials: LoginCredentials) {
    authState.value.isLoading = true;
    authState.value.error = null;

    const loginForm = useForm({
        email: credentials.email,
        password: credentials.password,
        remember: credentials.remember || false,
    });

    return new Promise((resolve, reject) => {
        loginForm.post('/login', {
            onSuccess: (page: any) => {
                // Initialize auth from page props after successful login
                if (page.props.auth) {
                    initializeAuth(page.props.auth);
                }
                authState.value.isLoading = false;
                resolve(page);
            },
            onError: (errors: Record<string, string[]>) => {
                authState.value.error =
                    Object.values(errors)[0]?.[0] || 'Login failed';
                authState.value.isLoading = false;
                reject(new Error(authState.value.error));
            },
        });
    });
}

/**
 * Register function using Inertia form
 * Routes to /register/doctor or /register/patient based on credentials type
 */
function register(credentials: RegisterCredentials) {
    authState.value.isLoading = true;
    authState.value.error = null;

    // Determine if doctor or patient registration
    const isDoctorRegister = 'specialization' in credentials;
    const endpoint = isDoctorRegister
        ? '/register/doctor'
        : '/register/patient';

    const registerForm = useForm(credentials);

    return new Promise((resolve, reject) => {
        registerForm.post(endpoint, {
            onSuccess: (page: any) => {
                // Initialize auth from page props after successful registration
                if (page.props.auth) {
                    initializeAuth(page.props.auth);
                }
                authState.value.isLoading = false;
                resolve(page);
            },
            onError: (errors: Record<string, string[]>) => {
                authState.value.error =
                    Object.values(errors)[0]?.[0] || 'Registration failed';
                authState.value.isLoading = false;
                reject(new Error(authState.value.error));
            },
        });
    });
}

/**
 * Logout function using Inertia form
 * Clears auth state even if request fails
 */
function logout() {
    authState.value.isLoading = true;

    const logoutForm = useForm({});

    return new Promise((resolve, reject) => {
        logoutForm.post('/logout', {
            onFinish: () => {
                clearAuth();
                authState.value.isLoading = false;
                resolve(true);
            },
            onError: () => {
                // Clear auth even if logout fails
                clearAuth();
                authState.value.isLoading = false;
                reject(new Error('Logout failed'));
            },
        });
    });
}

/**
 * Type guard: Check if user is a doctor
 */
function checkIsDoctor(user: User | null): user is Doctor {
    if (!user) return false;
    return 'specialization' in user && 'license_number' in user;
}

/**
 * Type guard: Check if user is a patient
 */
function checkIsPatient(user: User | null): user is Patient {
    if (!user) return false;
    return 'date_of_birth' in user && 'medical_history' in user;
}

/**
 * Safe getter: Return user as Doctor or null
 */
function getAsDoctor(): Doctor | null {
    if (authState.value.user && checkIsDoctor(authState.value.user)) {
        return authState.value.user;
    }
    return null;
}

/**
 * Safe getter: Return user as Patient or null
 */
function getAsPatient(): Patient | null {
    if (authState.value.user && checkIsPatient(authState.value.user)) {
        return authState.value.user;
    }
    return null;
}

/**
 * Clear error message
 */
function clearError() {
    authState.value.error = null;
}

/**
 * Use Auth Composable
 * Provides authentication state and methods for login/logout/register
 */
export function useAuth() {
    // Computed properties for reactive state
    const user = computed(() => authState.value.user);
    const role = computed(() => authState.value.role);
    const token = computed(() => authState.value.token);
    const isAuthenticated = computed(() => authState.value.isAuthenticated);
    const isLoading = computed(() => authState.value.isLoading);
    const error = computed(() => authState.value.error);
    const isDoctor = computed(() => authState.value.role === UserRole.DOCTOR);
    const isPatient = computed(() => authState.value.role === UserRole.PATIENT);
    const isAdmin = computed(() => authState.value.role === UserRole.ADMIN);

    return {
        // State
        user,
        role,
        token,
        isAuthenticated,
        isLoading,
        error,
        isDoctor,
        isPatient,
        isAdmin,

        // Initialization
        initializeAuth,

        // Authentication methods
        login,
        register,
        logout,

        // Token management
        setToken,
        getToken,
        hasValidToken,

        // Type guards and safe getters
        checkIsDoctor,
        checkIsPatient,
        getAsDoctor,
        getAsPatient,

        // State management
        clearAuth,
        clearError,

        // Direct state access (for advanced use cases)
        state: authState,
    };
}
