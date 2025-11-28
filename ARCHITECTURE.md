# System Architecture Documentation

## 🏗️ Overall System Architecture

```
┌────────────────────────────────────────────────────────────────┐
│                   Clinic Management System                     │
│                                                                │
│  ┌──────────────┐              ┌──────────────┐               │
│  │   Frontend   │              │   Backend    │               │
│  │   (Vue 3)    │ ◄─────────► │  (Laravel)   │               │
│  │  Inertia.js  │              │ TypeScript   │               │
│  └──────────────┘              └──────────────┘               │
│         │                              │                      │
│         │                              ├─ API Routes          │
│         │                              ├─ Controllers         │
│         │                              ├─ Models              │
│         │                              ├─ Services            │
│         │                              └─ Middleware          │
│         │                                                     │
└────────────────────────────────────────────────────────────────┘
                              ▼
                    ┌──────────────────┐
                    │   Database       │
                    │  (SQLite/MySQL)  │
                    │                  │
                    │ - doctors        │
                    │ - patients       │
                    │ - appointments   │
                    │ - prescriptions  │
                    │ - scans          │
                    │ - messages       │
                    └──────────────────┘
                              ▼
                    ┌──────────────────┐
                    │  File Storage    │
                    │  (storage/app)   │
                    │                  │
                    │ - /scans/        │
                    │ - /avatars/      │
                    └──────────────────┘
```

---

## 🔐 Authentication Flow Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│              Multi-Guard Authentication System                 │
└─────────────────────────────────────────────────────────────────┘

                    ┌─────────────────┐
                    │  Client Request │
                    └────────┬────────┘
                             │
        ┌────────────────────┼────────────────────┐
        │                    │                    │
        ▼                    ▼                    ▼
   ┌─────────┐         ┌─────────┐         ┌──────────┐
   │ Register│         │  Login  │         │  API     │
   │(Public) │         │(Public) │         │Request   │
   └────┬────┘         └────┬────┘         └────┬─────┘
        │                   │                   │
        ├─────────┬─────────┤                   │
        │         │         │                   │
        ▼         ▼         ▼                   ▼
   ┌────────────────────┐      ┌─────────────────────┐
   │ Generate API Token │      │   Verify Bearer     │
   │ (80 chars random)  │      │  Token in Header    │
   └────────┬───────────┘      └──────────┬──────────┘
            │                             │
            └─────────────┬───────────────┘
                          │
                    ┌─────▼──────┐
                    │ Middleware │
                    │  Validates │
                    │   Token    │
                    └─────┬──────┘
                          │
            ┌─────────────┼─────────────┐
            │             │             │
       ┌────▼───┐     ┌───▼────┐   ┌──▼───┐
       │  Valid │     │ Expired│   │Invalid│
       │         │     │        │   │      │
       └────┬───┘     └───┬────┘   └──┬───┘
            │             │            │
            ▼             ▼            ▼
       ┌──────┐      ┌────────┐   ┌────────┐
       │ 200  │      │ 401    │   │ 401    │
       │  OK  │      │Renew   │   │Deny    │
       └──────┘      └────────┘   └────────┘
```

---

## 📊 Database Entity Relationship Diagram

```
┌───────────────────────────────────────────────────────────┐
│                      Database Schema                      │
└───────────────────────────────────────────────────────────┘

      DOCTORS                           PATIENTS
    ┌─────────┐                       ┌─────────┐
    │ id (PK) │                       │ id (PK) │
    ├─────────┤                       ├─────────┤
    │ name    │                       │ name    │
    │ email   │◄──────────┐   ┌──────►│ email   │
    │password │           │   │       │password │
    │phone    │           │   │       │phone    │
    │specnote │           │   │       │dob      │
    │license# │           │   │       │gender   │
    │api_token│           │   │       │address  │
    │timestamps           │   │       │api_token│
    └─────────┘           │   │       │timestamps
                          │   │       └─────────┘
                          │   │
                 ┌────────┴───┴────────┐
                 │                    │
              1:N                   1:N
           ┌──────────────────────────────┐
           │   APPOINTMENTS              │
           ├──────────────────────────────┤
           │ id (PK)                    │
           │ doctor_id (FK) ────────┘   │
           │ patient_id (FK) ────────┘  │
           │ appointment_date           │
           │ appointment_time           │
           │ reason                     │
           │ status                     │
           │ notes                      │
           │ timestamps                 │
           └──────────────────────────────┘
                    │
           1:N      │      1:N
         ┌─────────┴─────────┐
         │                   │
    ┌────▼──────────┐   ┌────▼──────────────┐
    │PRESCRIPTIONS │   │ SCAN_SUBMISSIONS  │
    ├──────────────┤   ├───────────────────┤
    │ id (PK)      │   │ id (PK)           │
    │ doctor_id(FK)│   │ patient_id (FK)   │
    │patient_id(FK)│   │appointment_id(FK) │
    │appt_id (FK)  │   │file_path          │
    │medications   │   │file_name          │
    │dosage        │   │file_type          │
    │frequency     │   │scan_type          │
    │duration      │   │ai_analysis_result │
    │instructions  │   │ai_confidence      │
    │status        │   │status             │
    │prescribed_at │   │uploaded_date      │
    │timestamps    │   │timestamps         │
    └──────────────┘   └───────────────────┘

         ┌──────────────────────────────┐
         │      MESSAGES               │
         ├──────────────────────────────┤
         │ id (PK)                    │
         │ appointment_id (FK)        │
         │ sender_id (Polymorphic)    │──┐ Can be:
         │ sender_type (Polymorphic)  │  ├─ Doctor
         │ message (Text)             │  └─ Patient
         │ is_read                    │
         │ read_at                    │
         │ timestamps                 │
         └──────────────────────────────┘
                    │
                 1:N │
           ┌─────────┴────────────┐
           │                      │
        belongs to             belongs to
        APPOINTMENT           APPOINTMENT
```

---

## 🔄 Request-Response Flow

### Doctor Login Flow

```
┌─────────────────────────────────────────────────────────────┐
│                   Doctor Login Request                      │
└─────────────────────────────────────────────────────────────┘

User Input
  │
  └─► POST /api/auth/doctor/login
        │ email: "john@clinic.com"
        │ password: "secure123"
        │
        ▼
  ┌──────────────────────────┐
  │ DoctorAuthController     │
  │ • login() method         │
  │                          │
  │ 1. Validate request      │
  │ 2. Find doctor by email  │
  │ 3. Check password        │
  │ 4. Generate 80-char      │
  │    random token          │
  │ 5. Store in api_token    │
  │ 6. Return response       │
  └──────────┬───────────────┘
             │
             ▼
      Database Update
        │ SET api_token = 'xc4d9e0...'
        │ WHERE id = 1
        │
        ▼
    Response 201 Created
      │ {
      │   "message": "Login successful",
      │   "doctor": { id, name, email, ... },
      │   "token": "xc4d9e0..."
      │ }
      │
      ▼
   Client stores token
   Uses for future requests:
   Authorization: Bearer xc4d9e0...
```

### Appointment Creation Flow

```
┌─────────────────────────────────────────────────────────────┐
│              Create Appointment Request                    │
└─────────────────────────────────────────────────────────────┘

Doctor (Authenticated)
  │
  └─► POST /api/doctor/appointments
        │ auth:doctor_api middleware
        │
        ▼
  ┌─────────────────────────────────────────┐
  │ AppointmentController::store()           │
  │                                         │
  │ 1. Validate token (middleware)          │
  │ 2. Get authenticated doctor             │
  │ 3. Validate request data:               │
  │    - patient_id exists                  │
  │    - appointment_date (future)          │
  │    - time format valid                  │
  │                                         │
  │ 4. Create appointment:                  │
  │    Appointment::create([                │
  │      'doctor_id' => auth()->id(),       │
  │      'patient_id' => $request->patient, │
  │      'appointment_date' => ...,         │
  │      'appointment_time' => ...,         │
  │      'reason' => ...,                   │
  │      'status' => 'pending'              │
  │    ])                                   │
  │                                         │
  │ 5. Return appointment with:             │
  │    - Doctor details                     │
  │    - Patient details                    │
  │    - Timestamps                         │
  └──────────┬──────────────────────────────┘
             │
             ▼
      Database: INSERT
        appointments
          (doctor_id, patient_id, ...)
          VALUES (1, 2, ...)
        │
        ▼
    Response 201 Created
      │ {
      │   "id": 1,
      │   "doctor_id": 1,
      │   "patient_id": 2,
      │   "appointment_date": "2025-12-25",
      │   "status": "pending",
      │   "created_at": "2025-11-21T..."
      │ }
      │
      ▼
   Client displays confirmation
```

### Scan Upload with AI Analysis

```
┌──────────────────────────────────────────────────────────┐
│         Upload Medical Scan + AI Analysis              │
└──────────────────────────────────────────────────────────┘

Patient (Authenticated)
  │
  └─► POST /api/patient/scans
        │ Content-Type: multipart/form-data
        │ file: [medical_image.jpg]
        │ appointment_id: 1
        │ scan_type: "CT"
        │
        ▼
  ┌──────────────────────────────────────┐
  │ ScanSubmissionController::store()     │
  │                                      │
  │ 1. Validate token                    │
  │ 2. Validate file:                    │
  │    - Type (jpg, png, pdf, dicom)    │
  │    - Size (< 50MB)                  │
  │ 3. Store file:                       │
  │    storage/app/scans/                │
  │    {appt_id}/{uuid}.ext              │
  │                                      │
  │ 4. Call AIService::analyzeScan():    │
  │    - Send file path                  │
  │    - Get predictions array           │
  │    - Calculate confidence            │
  │                                      │
  │ 5. Create ScanSubmission record      │
  │    with ai_analysis_result (JSON)    │
  │                                      │
  │ 6. Return scan data with results     │
  └──────────┬───────────────────────────┘
             │
             ├─► File Stored
             │   storage/app/scans/1/abc123.jpg
             │
             └─► AIService::analyzeScan()
                   │
                   ├─ Mock Mode (USE_MOCK_AI=true)
                   │  └─► Returns simulated predictions
                   │      {
                   │        "status": "success",
                   │        "predictions": [
                   │          {
                   │            "class": "normal",
                   │            "confidence": 0.92
                   │          },
                   │          ...
                   │        ]
                   │      }
                   │
                   └─ Real Mode (USE_MOCK_AI=false)
                      └─► Calls HuggingFace API
                          POST https://api-inference.huggingface.co/
                          models/{model_id}
                          with Bearer token

             ▼
      Database: INSERT
        scan_submissions
          (patient_id, appointment_id,
           file_path, ai_analysis_result,
           ai_confidence, status)
          VALUES (2, 1, '...', '...', 0.92,
                  'analyzed')
        │
        ▼
    Response 201 Created
      │ {
      │   "id": 1,
      │   "patient_id": 2,
      │   "appointment_id": 1,
      │   "file_name": "abc123.jpg",
      │   "scan_type": "CT",
      │   "status": "analyzed",
      │   "ai_confidence": 0.92,
      │   "ai_analysis_result": {
      │     "predictions": [...]
      │   }
      │ }
      │
      ▼
   Client displays analysis results
```

---

## 🔐 Guard & Middleware Architecture

```
┌────────────────────────────────────────────────────────────┐
│              Authentication Guards System                 │
└────────────────────────────────────────────────────────────┘

Request arrives
  │
  └─► Check Authorization header
        │
        ├─ No header → 401 Unauthorized
        │
        └─ Has: "Bearer {token}"
             │
             ▼
        Parse token from header
             │
             ├─────────────────┬──────────────────┐
             │                 │                  │
             ▼                 ▼                  ▼
       ┌──────────┐      ┌───────────┐    ┌──────────┐
       │ Doctor   │      │ Patient   │    │ Invalid  │
       │ Guard    │      │ Guard     │    │ Format   │
       └────┬─────┘      └─────┬─────┘    └────┬─────┘
            │                  │               │
            ├─ Look in doctors │              401
            │   table          │
            │   api_token col  │
            │                  │
            └────┬─────────────┘
                 │
             ┌───┴────┐
             │        │
       ┌─────▼──┐ ┌───▼──────┐
       │  Found │ │ Not Found │
       │        │ │          │
       └─────┬──┘ └────┬─────┘
             │         │
         Grant      401/403
         Access

config/auth.php:
┌─────────────────────────┐
│ 'guards'                │
│                         │
│ doctor:                 │
│  - driver: 'session'    │
│  - provider: 'doctors'  │
│                         │
│ doctor_api:             │
│  - driver: 'token'      │
│  - provider: 'doctors'  │
│                         │
│ patient:                │
│  - driver: 'session'    │
│  - provider: 'patients' │
│                         │
│ patient_api:            │
│  - driver: 'token'      │
│  - provider: 'patients' │
│                         │
│ 'providers'             │
│                         │
│ doctors:                │
│  - driver: 'eloquent'   │
│  - model: 'Doctor'      │
│                         │
│ patients:               │
│  - driver: 'eloquent'   │
│  - model: 'Patient'     │
└─────────────────────────┘
```

---

## 🎯 Request Authorization Flow

```
┌──────────────────────────────────────────────────────────┐
│         Authorization & Access Control                  │
└──────────────────────────────────────────────────────────┘

Authenticated Request
  │
  └─► Controller Method
        │
        ├─► AppointmentController::store()
        │   │
        │   ├─ Get authenticated doctor: auth()->id()
        │   │
        │   ├─ Verify doctor can create appointment
        │   │  for patient_id in request
        │   │
        │   └─ Return 403 if not authorized
        │
        ├─► PrescriptionController::update()
        │   │
        │   ├─ Get prescription
        │   │
        │   ├─ Check: is this doctor's prescription?
        │   │  if ($prescription->doctor_id !== auth()->id())
        │   │    return 403
        │   │
        │   └─ Proceed with update
        │
        └─► ScanSubmissionController::show()
            │
            ├─ Get scan
            │
            ├─ Check: is this patient's scan?
            │  if ($scan->patient_id !== auth()->id())
            │    return 403
            │
            └─ Return scan data

Common Patterns:

Doctor Only:
  if (auth()->guard('doctor_api')->check()) {
    // Proceed
  } else {
    abort(403);
  }

Patient Only:
  if (auth()->guard('patient_api')->check()) {
    // Proceed
  } else {
    abort(403);
  }

Resource Owner Check:
  $appointment = Appointment::find($id);
  if ($appointment->doctor_id !== auth()->id()) {
    abort(403);
  }
```

---

## 📱 Request-Response Data Flow

```
┌────────────────────────────────────────────────────────┐
│              Typical API Response Flow                 │
└────────────────────────────────────────────────────────┘

Client Request
  │
  ├─ HTTP Method: GET/POST/PUT/DELETE
  ├─ URL: /api/doctor/appointments
  ├─ Headers:
  │  - Authorization: Bearer {token}
  │  - Content-Type: application/json
  ├─ Body: {...}
  │
  ▼
Server Processing
  │
  ├─ 1. Route matching (routes/api.php)
  ├─ 2. Middleware chain:
  │     - CORS middleware
  │     - auth:doctor_api middleware
  │     - rate limiting
  │
  ├─ 3. Controller method
  │     - Validate request
  │     - Query database
  │     - Apply business logic
  │
  ├─ 4. Response formatting
  │
  ▼
Response
  │
  ├─ Status Code (200, 201, 400, 401, 403, 404, 422, 500)
  ├─ Headers:
  │  - Content-Type: application/json
  │  - X-RateLimit-Limit: 60
  │  - X-RateLimit-Remaining: 59
  │
  ├─ Body (JSON):
  │  {
  │    "data": {...},
  │    "message": "Success",
  │    "meta": {
  │      "pagination": {...}
  │    }
  │  }
  │
  ▼
Client Handling
  │
  ├─ Parse response
  ├─ Update UI
  ├─ Store token if auth response
  ├─ Show error if status >= 400
```

---

## 🏢 Service Layer Architecture

```
┌────────────────────────────────────────────────────────┐
│              Service Layer Components                 │
└────────────────────────────────────────────────────────┘

Controllers (HTTP Layer)
    │
    ├─► AppointmentController
    │   └─ Uses Model methods
    │
    ├─► PrescriptionController
    │   └─ Uses Model methods
    │
    ├─► ScanSubmissionController
    │   ├─ Uses ScanSubmission Model
    │   └─ Uses AIService (★)
    │
    └─► MessageController
        └─ Uses Message Model

        │
        ▼

Services (Business Logic)
        │
        └─► AIService
            ├─ analyzeScan($filePath, $type)
            │
            ├─ Mock Mode:
            │  - Returns hardcoded predictions
            │  - Deterministic per file
            │  - Simulates HuggingFace response
            │
            └─ Real Mode:
               - Calls HuggingFace API
               - Uses HUGGINGFACE_API_KEY
               - Returns real ML predictions

        │
        ▼

Models (Data Layer)
        │
        ├─► Doctor
        ├─► Patient
        ├─► Appointment
        ├─► Prescription
        ├─► ScanSubmission
        └─► Message

        │
        ▼

Database
        │
        ├─ doctors
        ├─ patients
        ├─ appointments
        ├─ prescriptions
        ├─ scan_submissions
        └─ messages
```

---

## 🔄 Message Polymorphism

````
┌────────────────────────────────────────────────────────┐
│      Polymorphic Sender Relationship (Messages)       │
└────────────────────────────────────────────────────────┘

Message Record in Database:
┌─────────────────────────────────────────┐
│ messages table                          │
├─────────────────────────────────────────┤
│ id              │ 1                     │
│ appointment_id  │ 1                     │
│ sender_id       │ 1  ◄─── Can be:      │
│ sender_type     │'Doctor' ◄─── Type ID │
│ message         │ "Results ready"      │
│ is_read         │ true                 │
│ read_at         │ 2025-11-21...        │
└─────────────────────────────────────────┘

In Message Model:
```php
public function sender()
{
    return $this->morphTo();
}
````

Resolution:
┌─────────────────────────────────────┐
│ When you call $message->sender │
├─────────────────────────────────────┤
│ │
│ 1. Check sender_type: 'Doctor' │
│ 2. Look up Doctor model │
│ 3. Find Doctor where id=1 │
│ 4. Return Doctor instance │
│ │
│ OR if sender_type: 'Patient': │
│ 1. Look up Patient model │
│ 2. Find Patient where id=1 │
│ 3. Return Patient instance │
└─────────────────────────────────────┘

Benefits:
✓ Single messages table (no duplication)
✓ Flexible sender types
✓ Easy to add new sender types
✓ Efficient queries with morphMany()

```

---

## 📊 Data Validation Flow

```

┌────────────────────────────────────────────────────────┐
│ Request Validation Pipeline │
└────────────────────────────────────────────────────────┘

Client Request
│
└─► POST /api/auth/doctor/register
│ {
│ "name": "Dr. Smith",
│ "email": "john@clinic.com",
│ "password": "secure123",
│ ...
│ }
│
▼
┌───────────────────────────────────┐
│ Route Binding │
│ routes/api.php │
│ │
│ Route::post('/register', │
│ 'DoctorAuthController@register' │
│ ) │
└──────────┬────────────────────────┘
│
▼
┌───────────────────────────────────┐
│ Request Injection │
│ Laravel auto-binds to: │
│ RegisterDoctorRequest $request │
└──────────┬────────────────────────┘
│
▼
┌───────────────────────────────────────┐
│ RegisterDoctorRequest::rules() │
│ app/Http/Requests/Auth/ │
│ RegisterDoctorRequest.php │
│ │
│ public function rules() │
│ { │
│ return [ │
│ 'name' => 'required|string|max: │
│ 'email' => 'required|email| │
│ unique:doctors', │
│ 'password' => 'required| │
│ confirmed|min:8', │
│ 'phone' => 'required|string', │
│ 'specialization' => 'required', │
│ 'license_number' => 'required| │
│ unique: │
│ doctors', │
│ ]; │
│ } │
└──────────┬───────────────────────────┘
│
┌────┴─────────────────┐
│ │
▼ ▼
All valid? Validation fails
│ │
▼ ▼
Proceed to 422 Response
Controller │ {
Method │ "message": "...",
│ │ "errors": {
▼ │ "email": [
Create Doctor │ "Email is taken"
and proceed │ ]
│ }
│ }

```

---

## 🗂️ File Organization & Responsibilities

```

┌────────────────────────────────────────────────────────┐
│ Codebase Organization │
└────────────────────────────────────────────────────────┘

HTTP Requests/Responses
↓
routes/api.php
├─ Defines endpoints
├─ Maps to controllers
├─ Applies middleware
└─ Specifies HTTP methods
↓
app/Http/Controllers/
├─ Auth/DoctorAuthController.php
│ ├─ register()
│ ├─ login()
│ ├─ logout()
│ └─ profile()
│
├─ Auth/PatientAuthController.php
│ └─ Same methods for patients
│
├─ AppointmentController.php
│ ├─ doctorIndex()
│ ├─ patientIndex()
│ ├─ store()
│ ├─ show()
│ ├─ updateStatus()
│ └─ destroy()
│
├─ PrescriptionController.php
│ └─ CRUD methods
│
├─ ScanSubmissionController.php
│ ├─ index()
│ ├─ store() ──► Calls AIService
│ └─ show()
│
└─ MessageController.php
├─ send()
└─ index()
↓
app/Http/Requests/Auth/
├─ RegisterDoctorRequest.php
├─ LoginDoctorRequest.php
├─ RegisterPatientRequest.php
└─ LoginPatientRequest.php
↓
app/Models/
├─ Doctor.php
├─ Patient.php
├─ Appointment.php
├─ Prescription.php
├─ ScanSubmission.php
└─ Message.php
↓
app/Services/
└─ AIService.php
↓
database/
├─ migrations/
│ ├─ create_doctors_table
│ ├─ create_patients_table
│ ├─ create_appointments_table
│ ├─ create_prescriptions_table
│ ├─ create_scan_submissions_table
│ └─ create_messages_table
│
└─ factories/
├─ DoctorFactory.php
├─ PatientFactory.php
├─ AppointmentFactory.php
├─ PrescriptionFactory.php
├─ ScanSubmissionFactory.php
└─ MessageFactory.php
↓
Database (SQLite/MySQL/PostgreSQL)

```

---

This comprehensive documentation covers all system architecture aspects for understanding, maintaining, and extending the clinic backend system.
```
