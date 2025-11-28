# Clinic Backend System - Implementation Complete

## 🎯 Project Overview

A complete Laravel backend for a clinic management system with multi-auth guards, appointment scheduling, prescription management, AI-powered CT scan analysis, and real-time messaging.

**Implementation Status:** ✅ All 7 Stages Complete

---

## 📋 Table of Contents

1. [Architecture Overview](#architecture-overview)
2. [Database Schema](#database-schema)
3. [Authentication System](#authentication-system)
4. [Project Structure](#project-structure)
5. [Setup Instructions](#setup-instructions)
6. [API Documentation](#api-documentation)
7. [Key Features](#key-features)

---

## 🏗️ Architecture Overview

### Multi-Guard Authentication

The system uses separate authentication guards for different user types:

```
┌─────────────────────────────────────────────────────────┐
│                  Clinic Management System                │
├─────────────────────────────────────────────────────────┤
│                                                          │
│  ┌──────────────────┐          ┌──────────────────┐   │
│  │  Doctor Guard    │          │  Patient Guard   │   │
│  │  (doctor/patient)│          │  (patient_api)   │   │
│  │                  │          │                  │   │
│  │ • Session (web)  │          │ • Session (web)  │   │
│  │ • Token (api)    │          │ • Token (api)    │   │
│  └──────────────────┘          └──────────────────┘   │
│         │                              │               │
│         ├─ Doctor Model               ├─ Patient Model│
│         │   (app/Models/Doctor.php)   │   (app/Models/Patient.php)
│         │                              │               │
│         └─────────────────────────────┼────────────┘  │
│                                       │               │
│                    ┌──────────────────┴─────────────┐ │
│                    │   Shared Resources             │ │
│                    │  • Appointments              │ │
│                    │  • Prescriptions             │ │
│                    │  • Scans                     │ │
│                    │  • Messages                  │ │
│                    └──────────────────────────────┘ │
│                                                          │
└─────────────────────────────────────────────────────────┘
```

### Guard Configuration (config/auth.php)

```php
'doctor' => [
    'driver' => 'session',
    'provider' => 'doctors',
],

'doctor_api' => [
    'driver' => 'token',
    'provider' => 'doctors',
],

'patient' => [
    'driver' => 'session',
    'provider' => 'patients',
],

'patient_api' => [
    'driver' => 'token',
    'provider' => 'patients',
],
```

---

## 🗄️ Database Schema

### Tables Overview

| Table              | Purpose                      | Relationships                             |
| ------------------ | ---------------------------- | ----------------------------------------- |
| `doctors`          | Store doctor profiles        | hasMany appointments, prescriptions       |
| `patients`         | Store patient profiles       | hasMany appointments, scans, messages     |
| `appointments`     | Link doctors & patients      | belongsTo both, hasMany prescriptions     |
| `prescriptions`    | Medical prescriptions        | belongsTo appointment, doctor, patient    |
| `scan_submissions` | Uploaded medical images      | belongsTo patient, appointment            |
| `messages`         | Doctor-patient communication | polymorphic sender, belongsTo appointment |

### Key Fields

**doctors table:**

- `id` (Primary Key)
- `name`, `email`, `password` (Unique)
- `phone`, `specialization`, `license_number` (Unique)
- `bio`, `profile_image`
- `api_token` (Unique) - For API authentication
- `timestamps`

**patients table:**

- `id` (Primary Key)
- `name`, `email`, `password` (Unique)
- `phone`, `date_of_birth`, `gender`, `address`
- `medical_history`, `profile_image`
- `api_token` (Unique) - For API authentication
- `timestamps`

**appointments table:**

- `id` (Primary Key)
- `doctor_id` (Foreign Key → doctors)
- `patient_id` (Foreign Key → patients)
- `appointment_date`, `appointment_time`
- `reason`, `status` (pending/completed/cancelled)
- `notes`
- `timestamps`

**prescriptions table:**

- `id` (Primary Key)
- `doctor_id`, `patient_id`, `appointment_id` (Foreign Keys)
- `medications` (JSON)
- `dosage`, `frequency`, `duration`, `instructions`
- `status` (active/completed/cancelled)
- `prescribed_date`
- `timestamps`

**scan_submissions table:**

- `id` (Primary Key)
- `patient_id`, `appointment_id` (Foreign Keys)
- `file_path`, `file_name`, `file_type`
- `scan_type` (CT, MRI, X-ray, etc.)
- `ai_analysis_result` (JSON)
- `ai_confidence` (Decimal 0-1)
- `status` (pending/analyzed/review_required)
- `uploaded_date`
- `timestamps`

**messages table:**

- `id` (Primary Key)
- `appointment_id` (Foreign Key)
- `sender_id`, `sender_type` (Polymorphic)
- `message` (Text)
- `is_read` (Boolean), `read_at` (Timestamp)
- `timestamps`

---

## 🔐 Authentication System

### Registration Flow

```
User Registration
    ↓
Validate Input
    ↓
Hash Password
    ↓
Generate API Token
    ↓
Create Record
    ↓
Return Token
```

### Login Flow

```
User Credentials
    ↓
Find User
    ↓
Verify Password
    ↓
Generate New Token
    ↓
Return Token + User Info
```

### Token Usage

```
API Request
    ↓
Authorization: Bearer {token}
    ↓
Middleware Validates Token
    ↓
Route Handler Executes
    ↓
Response
```

### Example: Doctor Login

```bash
POST /api/auth/doctor/login
Content-Type: application/json

{
  "email": "john.smith@clinic.com",
  "password": "secure_password_123"
}
```

Response:

```json
{
    "message": "Login successful",
    "doctor": {
        "id": 1,
        "name": "Dr. John Smith",
        "specialization": "Cardiology"
    },
    "token": "xc4d9e0f1g2h3i4j5k6l7m8n9o0p1q2r..."
}
```

---

## 📁 Project Structure

```
clinic/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── DoctorAuthController.php       (✅ Register, Login, Logout)
│   │   │   │   └── PatientAuthController.php      (✅ Register, Login, Logout)
│   │   │   ├── AppointmentController.php          (✅ CRUD + Status Updates)
│   │   │   ├── PrescriptionController.php         (✅ CRUD for Prescriptions)
│   │   │   ├── ScanSubmissionController.php       (✅ Upload + AI Analysis)
│   │   │   └── MessageController.php              (✅ Send + Retrieve Messages)
│   │   ├── Requests/
│   │   │   └── Auth/
│   │   │       ├── RegisterDoctorRequest.php      (✅ Validation)
│   │   │       ├── LoginDoctorRequest.php         (✅ Validation)
│   │   │       ├── RegisterPatientRequest.php     (✅ Validation)
│   │   │       └── LoginPatientRequest.php        (✅ Validation)
│   │   └── Middleware/
│   │       └── (Custom middleware can be added here)
│   │
│   ├── Models/
│   │   ├── Doctor.php                            (✅ With relationships)
│   │   ├── Patient.php                           (✅ With relationships)
│   │   ├── Appointment.php                       (✅ With relationships)
│   │   ├── Prescription.php                      (✅ With relationships)
│   │   ├── ScanSubmission.php                    (✅ With relationships)
│   │   └── Message.php                           (✅ Polymorphic relationships)
│   │
│   ├── Services/
│   │   └── AIService.php                         (✅ Mock HuggingFace Integration)
│   │
│   └── Providers/
│       └── AppServiceProvider.php
│
├── database/
│   ├── migrations/
│   │   ├── 2025_11_19_233943_create_doctors_table.php           (✅ Updated)
│   │   ├── 2025_11_19_234230_create_appointments_table.php      (✅ Updated)
│   │   ├── 2025_11_21_000001_create_patients_table.php          (✅ New)
│   │   ├── 2025_11_21_000002_create_prescriptions_table.php     (✅ New)
│   │   ├── 2025_11_21_000003_create_scan_submissions_table.php  (✅ New)
│   │   └── 2025_11_21_000004_create_messages_table.php          (✅ New)
│   │
│   └── factories/
│       ├── DoctorFactory.php                    (✅ For seeding)
│       ├── PatientFactory.php                   (✅ For seeding)
│       ├── AppointmentFactory.php               (✅ For seeding)
│       ├── PrescriptionFactory.php              (✅ For seeding)
│       ├── ScanSubmissionFactory.php            (✅ For seeding)
│       └── MessageFactory.php                   (✅ For seeding)
│
├── routes/
│   ├── web.php                                 (✅ Existing Fortify routes)
│   └── api.php                                 (✅ New - Complete API routes)
│
├── config/
│   └── auth.php                                (✅ Updated with new guards)
│
├── docs/
│   ├── API.md                                  (✅ Full API documentation)
│   └── api-collection.json                     (✅ Postman collection)
│
└── storage/
    └── app/
        └── scans/                              (📁 Scan files stored here)
```

---

## 🚀 Setup Instructions

### Prerequisites

- PHP 8.2+
- Composer
- Laravel 12
- SQLite/MySQL/PostgreSQL
- Node.js & npm

### Installation

1. **Install dependencies:**

```bash
composer install
npm install
```

2. **Environment setup:**

```bash
cp .env.example .env
php artisan key:generate
```

3. **Create database:**

```bash
# SQLite (default)
touch database/database.sqlite

# Or MySQL
# Update .env with database credentials
```

4. **Run migrations:**

```bash
php artisan migrate
```

5. **Seed demo data (optional):**

```bash
php artisan db:seed
# Or create specific demo data:
php artisan tinker
>>> Doctor::factory(5)->create()
>>> Patient::factory(10)->create()
>>> Appointment::factory(20)->create()
```

6. **Start development server:**

```bash
# Backend
php artisan serve

# Frontend (in new terminal)
npm run dev
```

7. **Create storage link:**

```bash
php artisan storage:link
```

---

## 📚 API Documentation

### Quick Links

- **Full Documentation:** `docs/API.md`
- **Postman Collection:** `docs/api-collection.json`

### API Base URL

```
Development: http://localhost:8000/api
Production: https://your-domain.com/api
```

### Health Check

```bash
GET /api/health
```

Response: `{"status": "ok"}`

### Import Postman Collection

1. Open Postman
2. Click "Import"
3. Select `docs/api-collection.json`
4. Set variables:
    - `base_url`: http://localhost:8000
    - `doctor_token`: (from login response)
    - `patient_token`: (from login response)

---

## ✨ Key Features

### 1. Multi-Auth Guards (Stage 1)

✅ Separate guards for Doctors and Patients
✅ Session-based (web) and token-based (API) authentication
✅ Provider-based user lookup
✅ Clean configuration structure

### 2. Database Models & Migrations (Stage 2)

✅ 6 fully-designed tables with proper relationships
✅ Eloquent models with meaningful relationships
✅ Foreign keys with cascading deletes
✅ Database factories for seeding
✅ Indexed columns for query performance

### 3. Authentication (Stage 3)

✅ Doctor registration & login
✅ Patient registration & login
✅ Profile retrieval
✅ Token-based API authentication
✅ Input validation with custom messages
✅ Password hashing (Laravel best practices)

### 4. Appointment System (Stage 4)

✅ Doctor can create appointments
✅ Doctor can view all their appointments
✅ Patient can view their appointments
✅ Status updates (pending/completed/cancelled)
✅ Appointment details with related data
✅ Proper authorization checks

### 5. Prescription Management (Stage 5)

✅ Doctor creates prescriptions
✅ Linked to appointments
✅ Stores medications as JSON
✅ Doctor can update/delete
✅ Patient can view
✅ Status tracking

### 6. Scan Submission & AI Analysis (Stage 5)

✅ Patient uploads medical scans
✅ Automatic AI analysis via mock HuggingFace
✅ File storage in `/storage/app/scans`
✅ Analysis results stored in database
✅ Confidence scores (0.0 - 1.0)
✅ Status: pending/analyzed/review_required
✅ Mock responses for testing
✅ Ready for real HuggingFace integration

**Mock AI Service Features:**

- Returns realistic confidence scores
- Simulates different analysis outcomes
- Deterministic results per file (for testing)
- Detailed error handling
- Logging of all analyses

### 7. Messaging System (Stage 6)

✅ Doctor-Patient 1-to-1 messaging
✅ Polymorphic relationships (sender can be doctor or patient)
✅ Read receipts (is_read, read_at)
✅ Conversation history with sorting
✅ Unread count tracking
✅ Proper authorization

### 8. API Documentation (Stage 7)

✅ Complete Markdown documentation
✅ All endpoints documented with examples
✅ Request/response formats
✅ Error handling guide
✅ Authentication explanation
✅ Postman collection (JSON)
✅ Rate limiting information
✅ Best practices section

---

## 🔄 Next Steps: Adding Sanctum (After Phase 1)

When ready to add Laravel Sanctum:

1. **Install Sanctum:**

```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

2. **Update auth.php guards:**

```php
'doctor_api' => [
    'driver' => 'sanctum',
    'provider' => 'doctors',
],

'patient_api' => [
    'driver' => 'sanctum',
    'provider' => 'patients',
],
```

3. **Use Sanctum in controllers:**

```php
// Instead of manual token
$token = $doctor->createToken('api-token')->plainTextToken;
```

4. **Update routes with Sanctum middleware:**

```php
Route::middleware('auth:sanctum')->group(function () {
    // Protected routes
});
```

---

## 🎯 Current Implementation Notes

### Public Visibility

All classes are currently public as requested. When moving to production:

- Mark classes/methods as `private` or `protected` where appropriate
- Implement role-based authorization middleware
- Add comprehensive logging

### Mock AI Service

The AI service currently returns mock responses for testing. To integrate real HuggingFace:

- Set `HUGGINGFACE_API_KEY` in `.env`
- Choose a medical imaging model
- Set `USE_MOCK_AI=false`
- Test with real scan images

### Token Storage

API tokens are stored in plain text in the database. When adding Sanctum:

- Tokens will be automatically hashed
- More secure session management
- Optional: add SPA middleware for frontend

---

## 📝 Common Commands

```bash
# Database
php artisan migrate                    # Run migrations
php artisan migrate:rollback          # Rollback migrations
php artisan db:seed                   # Seed demo data
php artisan tinker                    # Interactive shell

# Testing
php artisan test                      # Run tests
php artisan pest                      # Run Pest tests

# API Testing
php artisan serve                     # Start dev server
curl http://localhost:8000/api/health # Test endpoint

# Code Quality
./vendor/bin/pint                     # Format code
./vendor/bin/phpstan analyse          # Static analysis
```

---

## 🐛 Troubleshooting

### Common Issues

**Token authentication not working:**

- Verify token is in `Authorization: Bearer {token}` header
- Check token hasn't expired (currently no expiration, add when needed)
- Confirm correct guard in middleware

**File upload failing:**

- Check `storage/app/scans` directory is writable
- Verify file size < 50MB
- Ensure file type is allowed (jpg, png, pdf, dicom)

**Database errors:**

- Run `php artisan migrate:fresh` to reset
- Check database credentials in `.env`
- Verify database exists and is accessible

---

## 📞 Support & Maintenance

### Code Organization

- Controllers: Thin, focused on HTTP logic
- Models: Business logic and relationships
- Services: Reusable business operations (AIService)
- Requests: Input validation
- Factories: Test data generation

### Future Enhancements

1. Add rate limiting middleware
2. Implement caching for frequently accessed data
3. Add WebSocket support for real-time updates
4. Implement logging and monitoring
5. Add audit trail for sensitive operations
6. Create admin panel for system management

---

## ✅ Implementation Checklist

- [x] Stage 1: Project Setup & Architecture
    - [x] Multi-auth guards configured
    - [x] API routes defined
    - [x] auth.php updated

- [x] Stage 2: Database & Models
    - [x] 6 migrations created
    - [x] 6 models with relationships
    - [x] 6 factories for seeding

- [x] Stage 3: Authentication Controllers
    - [x] DoctorAuthController (register, login, logout, profile)
    - [x] PatientAuthController (register, login, logout, profile)
    - [x] 4 validation request classes

- [x] Stage 4: Appointment System
    - [x] AppointmentController with all methods
    - [x] Doctor and patient views
    - [x] Status updates

- [x] Stage 5: Prescriptions & Scans
    - [x] PrescriptionController
    - [x] ScanSubmissionController
    - [x] AIService with mock responses

- [x] Stage 6: Messaging System
    - [x] MessageController
    - [x] Polymorphic relationships
    - [x] Read receipts

- [x] Stage 7: Documentation
    - [x] Complete API.md documentation
    - [x] Postman collection (JSON)
    - [x] This comprehensive README

---

**Implementation Completed:** November 21, 2025  
**Status:** Ready for Testing & Deployment  
**Next Phase:** Production hardening + Sanctum integration
