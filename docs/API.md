# Clinic System - Complete API Documentation

## Table of Contents

1. [Authentication](#authentication)
2. [Appointment Management](#appointment-management)
3. [Prescription Management](#prescription-management)
4. [Scan Submissions & AI Analysis](#scan-submissions--ai-analysis)
5. [Messaging System](#messaging-system)
6. [Error Handling](#error-handling)
7. [Rate Limiting](#rate-limiting)

---

## Authentication

### Overview

The Clinic System uses API token-based authentication with separate guards for Doctors and Patients.

**Authentication Flow:**

1. User registers with email and password
2. System generates unique API token
3. User includes token in `Authorization` header for all subsequent requests
4. On logout, token is invalidated

**Token Format:**

```
Authorization: Bearer {token}
```

**Token Regeneration:**

- New token generated on each login
- Previous token becomes invalid
- Logout invalidates current token

---

## Doctor Authentication Endpoints

### 1. Doctor Register

Register a new doctor account.

**Endpoint:** `POST /api/auth/doctor/register`

**Headers:**

```
Content-Type: application/json
Accept: application/json
```

**Request Body:**

```json
{
    "name": "Dr. John Smith",
    "email": "john.smith@clinic.com",
    "password": "secure_password_123",
    "password_confirmation": "secure_password_123",
    "phone": "+1-555-0100",
    "specialization": "Cardiology",
    "license_number": "LIC-2025-001"
}
```

**Response:** `201 Created`

```json
{
    "message": "Doctor registered successfully",
    "doctor": {
        "id": 1,
        "name": "Dr. John Smith",
        "email": "john.smith@clinic.com",
        "specialization": "Cardiology",
        "api_token": "xc4d9e0f1g2h3i4j5k6l7m8n9o0p1q2r3s4t5u6v7w8x9y0z1a2b3c4d5e6f7g8h9"
    },
    "token": "xc4d9e0f1g2h3i4j5k6l7m8n9o0p1q2r3s4t5u6v7w8x9y0z1a2b3c4d5e6f7g8h9"
}
```

**Validation Rules:**

- `name`: Required, string, max 255 characters
- `email`: Required, email, unique in doctors table
- `password`: Required, min 8 characters, must be confirmed
- `phone`: Optional, string, max 20 characters
- `specialization`: Required, string, max 100 characters
- `license_number`: Required, string, unique in doctors table

---

### 2. Doctor Login

Authenticate a doctor and receive an API token.

**Endpoint:** `POST /api/auth/doctor/login`

**Headers:**

```
Content-Type: application/json
Accept: application/json
```

**Request Body:**

```json
{
    "email": "john.smith@clinic.com",
    "password": "secure_password_123"
}
```

**Response:** `200 OK`

```json
{
    "message": "Login successful",
    "doctor": {
        "id": 1,
        "name": "Dr. John Smith",
        "email": "john.smith@clinic.com",
        "specialization": "Cardiology"
    },
    "token": "xc4d9e0f1g2h3i4j5k6l7m8n9o0p1q2r3s4t5u6v7w8x9y0z1a2b3c4d5e6f7g8h9"
}
```

**Validation Rules:**

- `email`: Required, email, must exist in doctors table
- `password`: Required, min 8 characters

**Error Response:** `401 Unauthorized`

```json
{
    "message": "Invalid email or password"
}
```

---

### 3. Doctor Logout

Invalidate the current API token and logout.

**Endpoint:** `POST /api/auth/doctor/logout`

**Headers:**

```
Content-Type: application/json
Accept: application/json
Authorization: Bearer {token}
```

**Response:** `200 OK`

```json
{
    "message": "Logged out successfully"
}
```

**Error Response:** `401 Unauthorized`

```json
{
    "message": "Unauthenticated"
}
```

---

### 4. Get Doctor Profile

Retrieve authenticated doctor's profile information.

**Endpoint:** `GET /api/auth/doctor/profile`

**Headers:**

```
Accept: application/json
Authorization: Bearer {token}
```

**Response:** `200 OK`

```json
{
    "id": 1,
    "name": "Dr. John Smith",
    "email": "john.smith@clinic.com",
    "phone": "+1-555-0100",
    "specialization": "Cardiology",
    "license_number": "LIC-2025-001",
    "bio": "Experienced cardiologist with 15 years of practice",
    "profile_image": null,
    "email_verified_at": "2025-11-21T10:00:00.000000Z",
    "created_at": "2025-11-21T09:30:00.000000Z",
    "updated_at": "2025-11-21T09:30:00.000000Z"
}
```

---

## Patient Authentication Endpoints

### 1. Patient Register

Register a new patient account.

**Endpoint:** `POST /api/auth/patient/register`

**Headers:**

```
Content-Type: application/json
Accept: application/json
```

**Request Body:**

```json
{
    "name": "John Doe",
    "email": "john.doe@email.com",
    "password": "secure_password_123",
    "password_confirmation": "secure_password_123",
    "phone": "+1-555-0200",
    "date_of_birth": "1990-05-15",
    "gender": "male",
    "address": "123 Main Street, City, State"
}
```

**Response:** `201 Created`

```json
{
    "message": "Patient registered successfully",
    "patient": {
        "id": 1,
        "name": "John Doe",
        "email": "john.doe@email.com",
        "phone": "+1-555-0200",
        "gender": "male"
    },
    "token": "xc4d9e0f1g2h3i4j5k6l7m8n9o0p1q2r3s4t5u6v7w8x9y0z1a2b3c4d5e6f7g8h9"
}
```

**Validation Rules:**

- `name`: Required, string, max 255 characters
- `email`: Required, email, unique in patients table
- `password`: Required, min 8 characters, must be confirmed
- `phone`: Optional, string, max 20 characters
- `date_of_birth`: Optional, date, must be before today
- `gender`: Optional, in: male, female, other
- `address`: Optional, string, max 500 characters

---

### 2. Patient Login

Authenticate a patient and receive an API token.

**Endpoint:** `POST /api/auth/patient/login`

**Headers:**

```
Content-Type: application/json
Accept: application/json
```

**Request Body:**

```json
{
    "email": "john.doe@email.com",
    "password": "secure_password_123"
}
```

**Response:** `200 OK`

```json
{
    "message": "Login successful",
    "patient": {
        "id": 1,
        "name": "John Doe",
        "email": "john.doe@email.com",
        "phone": "+1-555-0200"
    },
    "token": "xc4d9e0f1g2h3i4j5k6l7m8n9o0p1q2r3s4t5u6v7w8x9y0z1a2b3c4d5e6f7g8h9"
}
```

---

### 3. Patient Logout

Invalidate the current API token and logout.

**Endpoint:** `POST /api/auth/patient/logout`

**Headers:**

```
Content-Type: application/json
Accept: application/json
Authorization: Bearer {token}
```

**Response:** `200 OK`

```json
{
    "message": "Logged out successfully"
}
```

---

### 4. Get Patient Profile

Retrieve authenticated patient's profile information.

**Endpoint:** `GET /api/auth/patient/profile`

**Headers:**

```
Accept: application/json
Authorization: Bearer {token}
```

**Response:** `200 OK`

```json
{
    "id": 1,
    "name": "John Doe",
    "email": "john.doe@email.com",
    "phone": "+1-555-0200",
    "date_of_birth": "1990-05-15",
    "gender": "male",
    "address": "123 Main Street, City, State",
    "medical_history": "No known allergies",
    "profile_image": null,
    "email_verified_at": "2025-11-21T10:00:00.000000Z",
    "created_at": "2025-11-21T09:30:00.000000Z",
    "updated_at": "2025-11-21T09:30:00.000000Z"
}
```

---

## Appointment Management

### 1. Doctor: Get All Appointments

Retrieve all appointments for the authenticated doctor.

**Endpoint:** `GET /api/doctor/appointments`

**Headers:**

```
Accept: application/json
Authorization: Bearer {doctor_token}
```

**Query Parameters:**

- `page`: Integer (default: 1) - Pagination page
- `per_page`: Integer (default: 20) - Results per page

**Response:** `200 OK`

```json
{
    "data": [
        {
            "id": 1,
            "doctor_id": 1,
            "patient_id": 1,
            "appointment_date": "2025-12-05T14:30:00.000000Z",
            "appointment_time": "14:30",
            "reason": "Regular Checkup",
            "status": "pending",
            "notes": "Patient reported chest discomfort",
            "patient": {
                "id": 1,
                "name": "John Doe",
                "email": "john.doe@email.com",
                "phone": "+1-555-0200"
            },
            "created_at": "2025-11-21T10:00:00.000000Z"
        }
    ],
    "total": 5,
    "per_page": 20,
    "current_page": 1
}
```

---

### 2. Doctor: Create Appointment

Create a new appointment for a patient.

**Endpoint:** `POST /api/doctor/appointments`

**Headers:**

```
Content-Type: application/json
Accept: application/json
Authorization: Bearer {doctor_token}
```

**Request Body:**

```json
{
    "patient_id": 1,
    "appointment_date": "2025-12-05",
    "appointment_time": "14:30",
    "reason": "Regular Checkup",
    "notes": "Patient reported chest discomfort"
}
```

**Response:** `201 Created`

```json
{
    "message": "Appointment created successfully",
    "appointment": {
        "id": 1,
        "doctor_id": 1,
        "patient_id": 1,
        "appointment_date": "2025-12-05T14:30:00.000000Z",
        "appointment_time": "14:30",
        "reason": "Regular Checkup",
        "status": "pending",
        "notes": "Patient reported chest discomfort",
        "created_at": "2025-11-21T10:00:00.000000Z"
    }
}
```

**Validation Rules:**

- `patient_id`: Required, must exist in patients table
- `appointment_date`: Required, date, must be after today
- `appointment_time`: Required, time format H:i
- `reason`: Required, string, max 255 characters
- `notes`: Optional, string, max 1000 characters

---

### 3. Patient: Get All Appointments

Retrieve all appointments for the authenticated patient.

**Endpoint:** `GET /api/patient/appointments`

**Headers:**

```
Accept: application/json
Authorization: Bearer {patient_token}
```

**Response:** `200 OK`

```json
{
    "data": [
        {
            "id": 1,
            "doctor_id": 1,
            "patient_id": 1,
            "appointment_date": "2025-12-05T14:30:00.000000Z",
            "appointment_time": "14:30",
            "reason": "Regular Checkup",
            "status": "pending",
            "doctor": {
                "id": 1,
                "name": "Dr. John Smith",
                "specialization": "Cardiology",
                "email": "john.smith@clinic.com"
            },
            "created_at": "2025-11-21T10:00:00.000000Z"
        }
    ],
    "total": 3,
    "per_page": 20,
    "current_page": 1
}
```

---

### 4. Get Appointment Details

Retrieve details for a specific appointment.

**Endpoint:** `GET /api/appointments/{id}`

**Headers:**

```
Accept: application/json
Authorization: Bearer {token}
```

**Response:** `200 OK`

```json
{
    "id": 1,
    "doctor_id": 1,
    "patient_id": 1,
    "appointment_date": "2025-12-05T14:30:00.000000Z",
    "appointment_time": "14:30",
    "reason": "Regular Checkup",
    "status": "pending",
    "notes": "Patient reported chest discomfort",
    "doctor": {
        "id": 1,
        "name": "Dr. John Smith",
        "specialization": "Cardiology"
    },
    "patient": {
        "id": 1,
        "name": "John Doe",
        "email": "john.doe@email.com"
    },
    "prescriptions": [],
    "messages": [],
    "created_at": "2025-11-21T10:00:00.000000Z"
}
```

---

### 5. Doctor: Update Appointment Status

Update the status of an appointment.

**Endpoint:** `PUT /api/doctor/appointments/{id}/status`

**Headers:**

```
Content-Type: application/json
Accept: application/json
Authorization: Bearer {doctor_token}
```

**Request Body:**

```json
{
    "status": "completed"
}
```

**Response:** `200 OK`

```json
{
    "message": "Appointment status updated",
    "appointment": {
        "id": 1,
        "status": "completed",
        "updated_at": "2025-11-21T15:30:00.000000Z"
    }
}
```

**Status Values:**

- `pending` - Appointment scheduled
- `completed` - Appointment completed
- `cancelled` - Appointment cancelled

---

### 6. Doctor: Delete Appointment

Delete an appointment.

**Endpoint:** `DELETE /api/doctor/appointments/{id}`

**Headers:**

```
Accept: application/json
Authorization: Bearer {doctor_token}
```

**Response:** `200 OK`

```json
{
    "message": "Appointment deleted successfully"
}
```

---

## Prescription Management

### 1. Doctor: Create Prescription

Create a new prescription for an appointment.

**Endpoint:** `POST /api/doctor/prescriptions`

**Headers:**

```
Content-Type: application/json
Accept: application/json
Authorization: Bearer {doctor_token}
```

**Request Body:**

```json
{
    "appointment_id": 1,
    "medications": [
        { "name": "Aspirin", "strength": "500mg" },
        { "name": "Ibuprofen", "strength": "400mg" }
    ],
    "dosage": "1 tablet",
    "frequency": "Twice daily",
    "duration": "10 days",
    "instructions": "Take with food, avoid alcohol"
}
```

**Response:** `201 Created`

```json
{
    "message": "Prescription created successfully",
    "prescription": {
        "id": 1,
        "doctor_id": 1,
        "patient_id": 1,
        "appointment_id": 1,
        "medications": [
            { "name": "Aspirin", "strength": "500mg" },
            { "name": "Ibuprofen", "strength": "400mg" }
        ],
        "dosage": "1 tablet",
        "frequency": "Twice daily",
        "duration": "10 days",
        "instructions": "Take with food, avoid alcohol",
        "status": "active",
        "prescribed_date": "2025-11-21T10:00:00.000000Z"
    }
}
```

---

### 2. Doctor: Get All Prescriptions

Retrieve all prescriptions issued by the doctor.

**Endpoint:** `GET /api/doctor/prescriptions`

**Headers:**

```
Accept: application/json
Authorization: Bearer {doctor_token}
```

**Response:** `200 OK`

```json
{
    "data": [
        {
            "id": 1,
            "appointment_id": 1,
            "patient_id": 1,
            "medications": [],
            "dosage": "1 tablet",
            "frequency": "Twice daily",
            "status": "active",
            "patient": {
                "id": 1,
                "name": "John Doe"
            }
        }
    ],
    "total": 1
}
```

---

### 3. Patient: Get All Prescriptions

Retrieve all prescriptions issued to the patient.

**Endpoint:** `GET /api/patient/prescriptions`

**Headers:**

```
Accept: application/json
Authorization: Bearer {patient_token}
```

---

### 4. Get Prescription Details

Retrieve details for a specific prescription.

**Endpoint:** `GET /api/prescriptions/{id}`

**Headers:**

```
Accept: application/json
Authorization: Bearer {token}
```

---

### 5. Doctor: Update Prescription

Update an existing prescription.

**Endpoint:** `PUT /api/doctor/prescriptions/{id}`

**Headers:**

```
Content-Type: application/json
Accept: application/json
Authorization: Bearer {doctor_token}
```

**Request Body:**

```json
{
    "status": "completed",
    "instructions": "Updated instructions"
}
```

---

### 6. Doctor: Delete Prescription

Delete a prescription.

**Endpoint:** `DELETE /api/doctor/prescriptions/{id}`

**Headers:**

```
Accept: application/json
Authorization: Bearer {doctor_token}
```

---

## Scan Submissions & AI Analysis

### Overview

Patients can upload medical scans (CT, MRI, X-ray, etc.). The system automatically:

1. Stores the file securely
2. Calls HuggingFace AI API for analysis
3. Stores analysis results and confidence scores
4. Flags scans requiring doctor review

**AI Analysis Modes:**

- **Mock Mode (Development):** Returns realistic mock responses (enabled by default)
- **Real Mode (Production):** Calls actual HuggingFace models

To enable real AI analysis:

```
HUGGINGFACE_API_KEY=your_api_key
HUGGINGFACE_MODEL_ID=microsoft/resnet-50
USE_MOCK_AI=false
```

---

### 1. Patient: Upload Scan

Upload a medical scan file for AI analysis.

**Endpoint:** `POST /api/patient/scans`

**Headers:**

```
Content-Type: multipart/form-data
Authorization: Bearer {patient_token}
```

**Request Body (Form Data):**

- `file` (required): Binary file - JPEG, PNG, PDF, DICOM (max 50MB)
- `appointment_id` (optional): Integer - Link scan to appointment
- `scan_type` (optional): String - CT, MRI, X-ray, Ultrasound, PET, other

**Response:** `201 Created`

```json
{
    "message": "Scan uploaded and analyzed successfully",
    "scan": {
        "id": 1,
        "patient_id": 1,
        "appointment_id": 1,
        "file_name": "ct_scan_2025_11_21.jpg",
        "file_type": "jpg",
        "scan_type": "CT",
        "status": "analyzed",
        "ai_confidence": 0.92,
        "uploaded_date": "2025-11-21T10:00:00.000000Z",
        "ai_analysis_result": {
            "status": "success",
            "predictions": [
                {
                    "class": "normal",
                    "confidence": 0.92,
                    "label": "No abnormalities detected"
                }
            ],
            "processing_time_ms": 1250,
            "model_version": "v1.0"
        },
        "created_at": "2025-11-21T10:00:00.000000Z"
    }
}
```

**Analysis Status Values:**

- `pending` - Analysis in progress
- `analyzed` - Analysis complete, normal findings
- `review_required` - Abnormality detected, doctor review needed

---

### 2. Patient: Get All Scans

Retrieve all uploaded scans for the patient.

**Endpoint:** `GET /api/patient/scans`

**Headers:**

```
Accept: application/json
Authorization: Bearer {patient_token}
```

**Query Parameters:**

- `page`: Integer (default: 1)
- `per_page`: Integer (default: 20)

**Response:** `200 OK`

```json
{
    "data": [
        {
            "id": 1,
            "file_name": "ct_scan_2025_11_21.jpg",
            "scan_type": "CT",
            "status": "analyzed",
            "ai_confidence": 0.92,
            "uploaded_date": "2025-11-21T10:00:00.000000Z",
            "appointment_id": 1
        }
    ],
    "total": 3
}
```

---

### 3. Patient: Get Scan Details

Retrieve detailed information about a specific scan including full AI analysis.

**Endpoint:** `GET /api/patient/scans/{id}`

**Headers:**

```
Accept: application/json
Authorization: Bearer {patient_token}
```

**Response:** `200 OK`

```json
{
    "id": 1,
    "patient_id": 1,
    "appointment_id": 1,
    "file_name": "ct_scan_2025_11_21.jpg",
    "file_type": "jpg",
    "scan_type": "CT",
    "status": "analyzed",
    "ai_confidence": 0.92,
    "uploaded_date": "2025-11-21T10:00:00.000000Z",
    "ai_analysis_result": {
        "status": "success",
        "predictions": [
            {
                "class": "normal",
                "confidence": 0.92,
                "label": "No abnormalities detected"
            }
        ],
        "processing_time_ms": 1250,
        "raw_output": "Model analysis output",
        "model_version": "v1.0"
    },
    "appointment": {
        "id": 1,
        "reason": "Regular Checkup",
        "appointment_date": "2025-12-05T14:30:00.000000Z"
    }
}
```

---

## Messaging System

### 1. Send Message

Send a message to the other party within an appointment context.

**Endpoint:** `POST /api/messages/send`

**Headers:**

```
Content-Type: application/json
Accept: application/json
Authorization: Bearer {token}
```

**Request Body:**

```json
{
    "appointment_id": 1,
    "message": "I've reviewed your latest test results. Everything looks good!"
}
```

**Response:** `201 Created`

```json
{
    "message": "Message sent successfully",
    "data": {
        "id": 1,
        "appointment_id": 1,
        "sender_type": "doctor",
        "sender_id": 1,
        "message": "I've reviewed your latest test results. Everything looks good!",
        "is_read": false,
        "created_at": "2025-11-21T10:00:00.000000Z"
    }
}
```

**Validation Rules:**

- `appointment_id`: Required, must exist, user must be doctor or patient in appointment
- `message`: Required, string, max 5000 characters

---

### 2. Get Appointment Messages

Retrieve all messages for a specific appointment conversation.

**Endpoint:** `GET /api/appointments/{appointment_id}/messages`

**Headers:**

```
Accept: application/json
Authorization: Bearer {token}
```

**Query Parameters:**

- `page`: Integer (default: 1)
- `per_page`: Integer (default: 50)

**Response:** `200 OK`

```json
{
    "appointment_id": 1,
    "doctor": {
        "id": 1,
        "name": "Dr. John Smith"
    },
    "patient": {
        "id": 1,
        "name": "John Doe"
    },
    "messages": [
        {
            "id": 1,
            "sender_type": "doctor",
            "sender_id": 1,
            "sender": {
                "id": 1,
                "name": "Dr. John Smith",
                "type": "doctor"
            },
            "message": "Hello, how are you feeling today?",
            "is_read": true,
            "read_at": "2025-11-21T10:30:00.000000Z",
            "created_at": "2025-11-21T10:15:00.000000Z"
        },
        {
            "id": 2,
            "sender_type": "patient",
            "sender_id": 1,
            "sender": {
                "id": 1,
                "name": "John Doe",
                "type": "patient"
            },
            "message": "Better, thanks to the medication!",
            "is_read": true,
            "read_at": "2025-11-21T10:25:00.000000Z",
            "created_at": "2025-11-21T10:20:00.000000Z"
        }
    ],
    "unread_count": 0,
    "total": 2
}
```

**Features:**

- Messages automatically marked as read when retrieved
- Ordered chronologically (oldest first)
- Includes sender information
- Shows read status and timestamp

---

## Error Handling

### Standard Error Response Format

All errors follow this format:

```json
{
    "message": "Error message describing what went wrong",
    "errors": {
        "field_name": ["Error 1", "Error 2"]
    }
}
```

### HTTP Status Codes

| Code | Meaning              | Example                                       |
| ---- | -------------------- | --------------------------------------------- |
| 200  | OK                   | Successful GET, PUT request                   |
| 201  | Created              | Successful POST request                       |
| 202  | Accepted             | Request accepted for processing               |
| 400  | Bad Request          | Invalid parameters or validation errors       |
| 401  | Unauthorized         | Missing or invalid authentication token       |
| 403  | Forbidden            | Authenticated but not authorized for resource |
| 404  | Not Found            | Resource doesn't exist                        |
| 422  | Unprocessable Entity | Validation errors                             |
| 429  | Too Many Requests    | Rate limit exceeded                           |
| 500  | Server Error         | Internal server error                         |

### Example Error Responses

**Validation Error (422):**

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": ["The email has already been taken."],
        "password": ["The password must be at least 8 characters."]
    }
}
```

**Authentication Error (401):**

```json
{
    "message": "Unauthenticated"
}
```

**Authorization Error (403):**

```json
{
    "message": "Unauthorized"
}
```

---

## Rate Limiting

Rate limits apply per API token:

- **Authentication Endpoints:** 10 requests per minute
- **General API Endpoints:** 100 requests per minute
- **File Upload:** 50 requests per minute

When rate limit is exceeded:

```
HTTP 429 Too Many Requests

{
  "message": "Too Many Requests"
}
```

Headers indicate remaining requests:

- `X-RateLimit-Limit`: Total allowed requests
- `X-RateLimit-Remaining`: Requests remaining
- `X-RateLimit-Reset`: Unix timestamp when limit resets

---

## Implementation Notes

### Token Management

- Store token securely on client (secure HttpOnly cookies recommended)
- Include in `Authorization: Bearer {token}` header
- Refresh token on each login
- Clear token on logout

### Best Practices

1. Always use HTTPS in production
2. Validate input on client before sending
3. Handle errors gracefully
4. Implement retry logic for network failures
5. Log important events (login, prescription creation, scan upload)
6. Monitor API response times

### Testing

Use tools like:

- **Postman** - Import provided api-collection.json
- **cURL** - See examples in API documentation
- **Insomnia** - REST client alternative
- **Browser DevTools** - For debugging

---

## Support & Troubleshooting

### Common Issues

**401 Unauthorized**

- Verify token is included in Authorization header
- Check token hasn't expired/been invalidated
- Confirm correct guard (doctor_api vs patient_api)

**403 Forbidden**

- Verify user owns the resource
- Check appointment/prescription/scan ownership
- Confirm user role matches endpoint requirements

**422 Unprocessable Entity**

- Check all required fields are provided
- Verify field formats match validation rules
- Review error response for specific field errors

**500 Server Error**

- Contact support with request details
- Check server logs for error details
- Retry request after a brief delay

---

**Last Updated:** November 21, 2025
**API Version:** 1.0
