# Quick Start Guide - Testing the Clinic Backend API

## 🎯 5-Minute Setup

### Step 1: Start the Development Server

```powershell
cd "d:\Ziyad Graduation Project\clinic"
php artisan serve
```

Server runs at: `http://localhost:8000`

### Step 2: Run Migrations (First Time Only)

```powershell
# In a new PowerShell window
php artisan migrate
```

### Step 3: Create Test Data

```powershell
php artisan tinker

# Inside tinker shell:
>>> $doc = Doctor::factory()->create(['email' => 'doctor@clinic.com', 'password' => bcrypt('password123')])
>>> $pat = Patient::factory()->create(['email' => 'patient@clinic.com', 'password' => bcrypt('password123')])
>>> exit
```

---

## 🧪 Testing with cURL

### Health Check

```powershell
curl -X GET http://localhost:8000/api/health
```

### Doctor Login

```powershell
$body = @{
    email = "doctor@clinic.com"
    password = "password123"
} | ConvertTo-Json

curl -X POST `
  -H "Content-Type: application/json" `
  -d $body `
  http://localhost:8000/api/auth/doctor/login
```

**Response:**

```json
{
    "message": "Login successful",
    "doctor": {
        "id": 1,
        "name": "Dr. John Smith",
        "email": "doctor@clinic.com"
    },
    "token": "xc4d9e0f1g2h3i4j5k6l7m8n9o0p1q2r..."
}
```

### Patient Login

```powershell
$body = @{
    email = "patient@clinic.com"
    password = "password123"
} | ConvertTo-Json

curl -X POST `
  -H "Content-Type: application/json" `
  -d $body `
  http://localhost:8000/api/auth/patient/login
```

### Get Doctor Profile (Using Token)

```powershell
$token = "xc4d9e0f1g2h3i4j5k6l7m8n9o0p1q2r..."

curl -X GET `
  -H "Authorization: Bearer $token" `
  http://localhost:8000/api/auth/doctor/profile
```

---

## 📮 Testing with Postman

### 1. Import Collection

1. Open Postman
2. **File** → **Import** → Select `docs/api-collection.json`
3. Collection imported ✓

### 2. Set Environment Variables

1. Click **Environments** (top-left)
2. Click **"clinic-api"** (should auto-create)
3. Set values:
    - `base_url`: `http://localhost:8000`
    - `doctor_token`: (leave blank, will auto-populate)
    - `patient_token`: (leave blank, will auto-populate)

### 3. Run Authentication Flows

**Doctor Login:**

1. Go to **Authentication** folder
2. Click **"Doctor Login"** request
3. Update email/password if needed
4. Click **Send**
5. Token auto-saves to `doctor_token` variable ✓

**Patient Login:**

1. Similar process for **"Patient Login"**
2. Token auto-saves to `patient_token` variable ✓

### 4. Test Features

**Create Appointment (As Doctor):**

1. Go to **Appointments** folder
2. Click **"Create Appointment"**
3. Update `patient_id` if needed
4. Click **Send** → Status 201 ✓

**Upload Scan (As Patient):**

1. Go to **Scans & AI** folder
2. Click **"Upload Scan"**
3. Select test image file
4. Click **Send** → AI analyzes automatically ✓

---

## 💻 Testing with Insomnia

### 1. Import Collection

1. **File** → **Import** → Select `docs/api-collection.json`

### 2. Create Environment

1. **Preferences** → **Data** → **New Environment**
2. Name it: `clinic-dev`
3. Add:

```json
{
    "base_url": "http://localhost:8000",
    "doctor_token": "",
    "patient_token": ""
}
```

### 3. Test Endpoints

Same workflow as Postman

---

## 📋 Full Feature Test Scenario

### Scenario: Complete Appointment + Prescription + Scan Flow

#### 1. Register Doctor

```bash
POST /api/auth/doctor/register
Content-Type: application/json

{
  "name": "Dr. Sarah Johnson",
  "email": "sarah@clinic.com",
  "password": "secure123",
  "password_confirmation": "secure123",
  "phone": "+1234567890",
  "specialization": "Neurology",
  "license_number": "LIC-2025-001",
  "bio": "Expert in neurological disorders"
}
```

#### 2. Register Patient

```bash
POST /api/auth/patient/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@patient.com",
  "password": "secure123",
  "password_confirmation": "secure123",
  "phone": "+1987654321",
  "date_of_birth": "1990-05-15",
  "gender": "male",
  "address": "123 Main St, City"
}
```

#### 3. Doctor Creates Appointment

```bash
POST /api/doctor/appointments
Authorization: Bearer {doctor_token}
Content-Type: application/json

{
  "patient_id": 1,
  "appointment_date": "2025-12-25",
  "appointment_time": "14:30",
  "reason": "Follow-up consultation"
}
```

#### 4. Doctor Issues Prescription

```bash
POST /api/doctor/prescriptions
Authorization: Bearer {doctor_token}
Content-Type: application/json

{
  "appointment_id": 1,
  "patient_id": 1,
  "medications": [
    {"name": "Aspirin", "strength": "500mg"},
    {"name": "Vitamin B12", "strength": "1000mcg"}
  ],
  "dosage": "2 tablets twice daily",
  "frequency": "2x daily",
  "duration": "10 days",
  "instructions": "Take with food"
}
```

#### 5. Patient Uploads CT Scan

```bash
POST /api/patient/scans
Authorization: Bearer {patient_token}
Content-Type: multipart/form-data

Form Data:
  file: [select medical image]
  appointment_id: 1
  scan_type: "CT"
```

**Response includes AI analysis:**

```json
{
    "id": 1,
    "patient_id": 1,
    "appointment_id": 1,
    "scan_type": "CT",
    "status": "analyzed",
    "ai_confidence": 0.92,
    "ai_analysis_result": {
        "status": "success",
        "predictions": [
            {
                "class": "normal",
                "confidence": 0.92,
                "label": "No abnormalities detected"
            }
        ]
    }
}
```

#### 6. Doctor-Patient Messaging

```bash
POST /api/messages/send
Authorization: Bearer {doctor_token}
Content-Type: application/json

{
  "appointment_id": 1,
  "message": "Your CT scan analysis is ready. Results look normal."
}
```

#### 7. Get Conversation

```bash
GET /api/appointments/1/messages
Authorization: Bearer {patient_token}
```

---

## 🐳 Using Docker (Optional)

### Quick Docker Setup

```powershell
# Create Dockerfile if needed
docker build -t clinic-backend .
docker run -p 8000:8000 clinic-backend

# Laravel should be accessible at http://localhost:8000
```

---

## 📊 Database State Inspection

### View All Doctors

```powershell
php artisan tinker
>>> Doctor::all()
```

### View All Appointments

```powershell
>>> Appointment::with('doctor', 'patient')->get()
```

### View Latest Scan Analysis

```powershell
>>> ScanSubmission::latest()->with('patient')->first()
```

### View Messages for Appointment

```powershell
>>> Appointment::find(1)->messages()->get()
```

---

## 🔍 Debug Tips

### Enable Query Logging

In `config/logging.php`, set channel to `single` and tail logs:

```powershell
tail -f storage/logs/laravel.log
```

### Check HTTP Requests

Use browser DevTools → Network tab or Postman → Console

### Validate Token

```powershell
# Test token in Authorization header
Authorization: Bearer {your_token_here}

# Should return 200 OK with user data
```

### Check File Uploads

```powershell
# Scans are stored at:
storage/app/scans/{appointment_id}/

# Verify directory permissions:
ls -la storage/app/scans/
```

---

## ⚡ Performance Tips

### Cache Frequently Accessed Data

```php
$appointments = Cache::remember('doctor-appointments-' . $doctorId, 60, function () {
    return Appointment::where('doctor_id', $doctorId)->get();
});
```

### Use Pagination for Large Lists

```bash
GET /api/doctor/appointments?page=1&per_page=15
```

### Index Database Columns

Already done in migrations for:

- `doctor_id`, `patient_id`
- `appointment_date`, `status`
- `created_at`

---

## 🚨 Common Errors & Solutions

| Error                         | Cause                  | Solution                                 |
| ----------------------------- | ---------------------- | ---------------------------------------- |
| `401 Unauthorized`            | Invalid/missing token  | Check token in Authorization header      |
| `422 Unprocessable Entity`    | Validation failed      | Check request body matches schema        |
| `404 Not Found`               | Resource doesn't exist | Verify ID exists in database             |
| `500 Internal Server Error`   | Server exception       | Check `storage/logs/laravel.log`         |
| `Database connection refused` | DB not running         | Verify database exists and is accessible |

---

## 🎓 Learning Resources

- **Laravel Docs:** https://laravel.com/docs
- **Eloquent ORM:** https://laravel.com/docs/eloquent
- **API Design:** https://restfulapi.net/
- **Authentication:** https://laravel.com/docs/authentication

---

## 📞 Next Steps

After testing:

1. **Add More Test Data:**

    ```powershell
    php artisan db:seed
    ```

2. **Run Unit Tests:**

    ```powershell
    php artisan test
    ```

3. **Configure HuggingFace (Optional):**
    - Get API key from https://huggingface.co/settings/tokens
    - Add to `.env`: `HUGGINGFACE_API_KEY=hf_xxxxx`
    - Set `USE_MOCK_AI=false`

4. **Deploy to Production:**
    - Set up HTTPS
    - Configure domain
    - Add Sanctum for security
    - Enable rate limiting
    - Set up monitoring/logging

---

**Happy Testing! 🚀**

For issues or questions, refer to `IMPLEMENTATION.md` for architecture details or `docs/API.md` for endpoint reference.
