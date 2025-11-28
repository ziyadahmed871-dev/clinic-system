/**
 * Frontend Type Definitions for Clinic Management System
 * Single source of truth for all TypeScript interfaces and types
 * Ensures type safety across composables, components, and pages
 */

// ============================================================
// USER & AUTHENTICATION TYPES
// ============================================================

export enum UserRole {
    DOCTOR = 'doctor',
    PATIENT = 'patient',
    ADMIN = 'admin',
}

export interface Doctor {
    id: number;
    name: string;
    email: string;
    phone: string;
    specialization: string;
    license_number: string;
    bio?: string;
    api_token?: string;
    email_verified_at?: string | null;
    created_at: string;
    updated_at: string;
}

export interface Patient {
    id: number;
    name: string;
    email: string;
    phone: string;
    date_of_birth: string;
    gender: 'male' | 'female' | 'other';
    address: string;
    medical_history?: string;
    api_token?: string;
    email_verified_at?: string | null;
    created_at: string;
    updated_at: string;
}

export type User = Doctor | Patient;
export type UserType = 'doctor' | 'patient';

// ============================================================
// APPOINTMENT TYPES
// ============================================================

export enum AppointmentStatus {
    SCHEDULED = 'scheduled',
    COMPLETED = 'completed',
    CANCELLED = 'cancelled',
    NO_SHOW = 'no-show',
}

export interface Appointment {
    id: number;
    doctor_id: number;
    patient_id: number;
    appointment_date: string;
    appointment_time: string;
    reason: string;
    status: AppointmentStatus;
    notes?: string;
    doctor?: Doctor;
    patient?: Patient;
    created_at: string;
    updated_at: string;
}

export interface CreateAppointmentRequest {
    doctor_id: number;
    appointment_date: string;
    appointment_time: string;
    reason: string;
    notes?: string;
}

export interface UpdateAppointmentRequest {
    appointment_date?: string;
    appointment_time?: string;
    reason?: string;
    notes?: string;
    status?: AppointmentStatus;
}

// ============================================================
// PRESCRIPTION TYPES
// ============================================================

export enum PrescriptionStatus {
    ACTIVE = 'active',
    COMPLETED = 'completed',
    CANCELLED = 'cancelled',
}

export interface Medication {
    name: string;
    dosage: string;
    frequency: string;
    duration: string;
    instructions?: string;
}

export interface Prescription {
    id: number;
    doctor_id: number;
    patient_id: number;
    appointment_id: number;
    medications: Medication[];
    status: PrescriptionStatus;
    notes?: string;
    doctor?: Doctor;
    patient?: Patient;
    appointment?: Appointment;
    created_at: string;
    updated_at: string;
}

export interface CreatePrescriptionRequest {
    appointment_id: number;
    medications: Medication[];
    notes?: string;
}

export interface UpdatePrescriptionRequest {
    medications?: Medication[];
    status?: PrescriptionStatus;
    notes?: string;
}

// ============================================================
// SCAN SUBMISSION TYPES
// ============================================================

export enum ScanSubmissionStatus {
    PENDING = 'pending',
    PROCESSING = 'processing',
    COMPLETED = 'completed',
    FAILED = 'failed',
}

export enum ScanType {
    X_RAY = 'x-ray',
    CT_SCAN = 'ct-scan',
    MRI = 'mri',
    ULTRASOUND = 'ultrasound',
    BLOOD_TEST = 'blood-test',
    OTHER = 'other',
}

export interface AIAnalysisResult {
    analysis: string;
    findings: string[];
    recommendations: string[];
    [key: string]: any;
}

export interface ScanSubmission {
    id: number;
    patient_id: number;
    doctor_id?: number;
    scan_type: ScanType;
    scan_file_path: string;
    status: ScanSubmissionStatus;
    ai_analysis_result?: AIAnalysisResult | null;
    ai_confidence?: number | null;
    notes?: string;
    patient?: Patient;
    doctor?: Doctor;
    created_at: string;
    updated_at: string;
}

export interface UploadScanRequest {
    scan_type: ScanType;
    scan_file: File;
    notes?: string;
}

export interface UpdateScanRequest {
    notes?: string;
    status?: ScanSubmissionStatus;
}

// ============================================================
// MESSAGE TYPES
// ============================================================

export enum MessageSenderType {
    DOCTOR = 'doctor',
    PATIENT = 'patient',
}

export interface Message {
    id: number;
    appointment_id: number;
    sender_id: number;
    sender_type: MessageSenderType;
    message: string;
    is_read: boolean;
    read_at?: string | null;
    appointment?: Appointment;
    created_at: string;
    updated_at: string;
}

export interface CreateMessageRequest {
    appointment_id: number;
    message: string;
}

export interface MarkMessageReadRequest {
    message_id: number;
}

// ============================================================
// API RESPONSE TYPES
// ============================================================

export interface ApiError {
    message: string;
    errors?: Record<string, string[]>;
    status?: number;
}

export class ApiException extends Error {
    public status: number;
    public errors?: Record<string, string[]>;

    constructor(
        message: string,
        status: number = 500,
        errors?: Record<string, string[]>,
    ) {
        super(message);
        this.name = 'ApiException';
        this.status = status;
        this.errors = errors;
    }
}

export interface ApiResponse<T = any> {
    success: boolean;
    message?: string;
    data?: T;
    error?: string;
}

export interface PaginatedResponse<T = any> {
    success: boolean;
    data: T[];
    meta?: {
        current_page: number;
        from: number;
        last_page: number;
        path: string;
        per_page: number;
        to: number;
        total: number;
    };
    message?: string;
    links?: {
        first: string;
        last: string;
        prev: string | null;
        next: string | null;
    };
}

// ============================================================
// AUTHENTICATION REQUEST/RESPONSE TYPES
// ============================================================

export interface LoginCredentials {
    email: string;
    password: string;
    remember?: boolean;
}

export interface RegisterDoctorCredentials {
    name: string;
    email: string;
    password: string;
    password_confirmation: string;
    phone: string;
    specialization: string;
    license_number: string;
    bio?: string;
}

export interface RegisterPatientCredentials {
    name: string;
    email: string;
    password: string;
    password_confirmation: string;
    phone: string;
    date_of_birth: string;
    gender: 'male' | 'female' | 'other';
    address: string;
    medical_history?: string;
}

export type RegisterCredentials =
    | RegisterDoctorCredentials
    | RegisterPatientCredentials;

export interface AuthResponse {
    user: User;
    token?: string;
}

// ============================================================
// PAGE STATE & PROPS TYPES
// ============================================================

export interface AuthState {
    user: User | null;
    role: UserRole | null;
    token: string | null;
    isAuthenticated: boolean;
    isLoading: boolean;
    error: string | null;
}

export interface PaginationMeta {
    current_page: number;
    from: number;
    last_page: number;
    path: string;
    per_page: number;
    to: number;
    total: number;
}

export interface AppPageProps {
    auth?: {
        user: User;
        token?: string;
    };
    errors?: Record<string, string[]>;
    [key: string]: any;
}

export interface BreadcrumbItem {
    label: string;
    href?: string;
    active?: boolean;
}

export interface NavItem {
    label: string;
    href: string;
    icon?: string;
    children?: NavItem[];
}

// ============================================================
// FORM STATE TYPES
// ============================================================

export interface AppointmentFormState {
    doctor_id: number;
    appointment_date: string;
    appointment_time: string;
    reason: string;
    notes: string;
    errors: Record<string, string[]>;
    isSubmitting: boolean;
}

export interface PrescriptionFormState {
    appointment_id: number;
    medications: Medication[];
    notes: string;
    errors: Record<string, string[]>;
    isSubmitting: boolean;
}

export interface ScanFormState {
    scan_type: ScanType;
    scan_file: File | null;
    notes: string;
    errors: Record<string, string[]>;
    isSubmitting: boolean;
    uploadProgress: number;
}

export interface MessageFormState {
    message: string;
    errors: Record<string, string[]>;
    isSubmitting: boolean;
}

// ============================================================
// FILTER & QUERY TYPES
// ============================================================

export interface AppointmentFilters {
    status?: AppointmentStatus;
    doctor_id?: number;
    patient_id?: number;
    date_from?: string;
    date_to?: string;
    page?: number;
    per_page?: number;
}

export interface PrescriptionFilters {
    status?: PrescriptionStatus;
    doctor_id?: number;
    patient_id?: number;
    page?: number;
    per_page?: number;
}

export interface ScanFilters {
    scan_type?: ScanType;
    status?: ScanSubmissionStatus;
    page?: number;
    per_page?: number;
}

export interface MessageFilters {
    appointment_id: number;
    is_read?: boolean;
    page?: number;
    per_page?: number;
}
