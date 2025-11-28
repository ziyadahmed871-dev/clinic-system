# Custom Authentication System (Removed Fortify)

## Overview

Removed Laravel Fortify and implemented a custom authentication system using Doctor and Patient guards with separate providers.

## Changes Made

### 1. Removed Fortify Package

- **composer.json**: Removed `laravel/fortify` dependency
- **bootstrap/providers.php**: Removed `FortifyServiceProvider`
- **Deleted Files**:
    - `config/fortify.php`
    - `app/Providers/FortifyServiceProvider.php`

### 2. Created AuthController

**File**: `app/Http/Controllers/Auth/AuthController.php`

Methods:

- `registerDoctor()` - Register new doctor with doctor guard
- `registerPatient()` - Register new patient with patient guard
- `loginDoctor()` - Login doctor with doctor guard
- `loginPatient()` - Login patient with patient guard
- `logout()` - Logout from both guards

### 3. Updated Authentication Configuration

**File**: `config/auth.php`

Guards defined:

```php
'doctor' => ['driver' => 'session', 'provider' => 'doctors']
'patient' => ['driver' => 'session', 'provider' => 'patients']
```

Providers defined:

```php
'doctors' => ['driver' => 'eloquent', 'model' => App\Models\Doctor::class]
'patients' => ['driver' => 'eloquent', 'model' => App\Models\Patient::class]
```

### 4. Updated Web Routes

**File**: `routes/web.php`

Public Routes:

- `POST /register/doctor` → AuthController@registerDoctor
- `POST /register/patient` → AuthController@registerPatient
- `POST /login/doctor` → AuthController@loginDoctor
- `POST /login/patient` → AuthController@loginPatient
- `POST /logout` → AuthController@logout (requires auth:doctor,patient)

### 5. Updated Frontend Pages

#### Login.vue

- Added role selection (Doctor/Patient tabs)
- Detects selected role
- POSTs to `/login/doctor` or `/login/patient`
- Auto-redirects to correct dashboard

#### Register.vue

- Added role selection (Doctor/Patient tabs)
- Shows role-specific fields:
    - **Doctor**: Specialization, License Number
    - **Patient**: Date of Birth, Gender
- POSTs to `/register/doctor` or `/register/patient`
- Auto-redirects to correct dashboard

#### AppLayout.vue

- Updated logout to POST to `/logout` endpoint
- Uses Inertia's useForm for logout request

### 6. Database Seeders

**File**: `database/seeders/DatabaseSeeder.php`

Test Credentials:

**Doctors:**

- Email: `doctor@example.com`
- Password: `password`
- Name: Dr. Ahmed Hassan (Cardiology)

**Patients:**

- Email: `patient@example.com`
- Password: `password`
- Name: John Doe

## Authentication Flow

### Doctor Login

```
1. User selects "Doctor" role
2. Enters email & password
3. Form POSTs to /login/doctor
4. AuthController attempts Auth::guard('doctor')->attempt()
5. On success: Redirects to /doctor/dashboard
6. On failure: Shows validation error
```

### Patient Login

```
1. User selects "Patient" role
2. Enters email & password
3. Form POSTs to /login/patient
4. AuthController attempts Auth::guard('patient')->attempt()
5. On success: Redirects to /patient/dashboard
6. On failure: Shows validation error
```

### Doctor Registration

```
1. User selects "Doctor" role
2. Fills doctor-specific form (name, email, specialization, license_number, phone, password)
3. Form POSTs to /register/doctor
4. AuthController validates & creates Doctor model
5. Logs in with doctor guard
6. Redirects to /doctor/dashboard
```

### Patient Registration

```
1. User selects "Patient" role
2. Fills patient-specific form (name, email, date_of_birth, gender, phone, password)
3. Form POSTs to /register/patient
4. AuthController validates & creates Patient model
5. Logs in with patient guard
6. Redirects to /patient/dashboard
```

## Middleware Protection

All authenticated routes protected with:

```php
Route::middleware('auth:doctor,patient')->group(function () {
    // Doctor and Patient routes
});
```

This allows both doctors and patients to access their respective authenticated routes.

## Testing

### Test with Doctor Account

```
Email: doctor@example.com
Password: password
```

### Test with Patient Account

```
Email: patient@example.com
Password: password
```

Both accounts have full test data (appointments, prescriptions, scans, etc.)

## Session Management

- Sessions are stored in `storage/framework/sessions`
- Default session timeout: 120 minutes (configurable in `config/session.php`)
- Token-based auth disabled (can be added via Sanctum if needed later)

## Notes

- Removed all Fortify features (2FA, email verification, etc.)
- No automatic verification routes - can be added in future
- All authentication is session-based
- Doctor and Patient are completely separate models with separate guards
- No fallback to generic User model

## Future Enhancements

If needed, can add:

1. Laravel Sanctum for API token authentication
2. Custom email verification
3. Password reset functionality
4. Two-factor authentication
5. Remember me functionality
