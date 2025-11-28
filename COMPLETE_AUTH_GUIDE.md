# Custom Authentication System - Complete Setup Guide

## ✅ Implementation Complete

Fortify has been successfully removed and replaced with a custom authentication system using Doctor and Patient guards.

---

## 🔐 Authentication System Architecture

### Guards & Providers

**Doctor Guard**

- Driver: `session`
- Provider: `Doctor` model
- Database Table: `doctors`
- Features: Login, Register, Logout

**Patient Guard**

- Driver: `session`
- Provider: `Patient` model
- Database Table: `patients`
- Features: Login, Register, Logout

### User Models

Both `Doctor` and `Patient` extend `Authenticatable` and are independent entities:

- No relationship between Doctor and Patient tables
- Each has its own authentication context
- Session-based login per guard

---

## 📝 Login & Register Flow

### Login Page (`/login`)

**UI:**

- Role selection buttons (Doctor/Patient)
- Email & Password fields
- Remember me checkbox

**Form Submission:**

```
Doctor: POST /login/doctor
Patient: POST /login/patient
```

**Response:**

```
Success: Redirect to /doctor/dashboard or /patient/dashboard
Error: Display validation message
```

### Register Page (`/register`)

**UI:**

- Role selection buttons (Doctor/Patient)
- Common fields: Name, Email, Phone, Password
- Role-specific fields:
    - Doctor: Specialization, License Number
    - Patient: Date of Birth, Gender

**Form Submission:**

```
Doctor: POST /register/doctor
Patient: POST /register/patient
```

**Response:**

```
Success: Auto-login and redirect to dashboard
Error: Display validation message
```

---

## 🛣️ Route Structure

### Public Routes

```
GET  /            - Welcome page
GET  /login       - Login page
GET  /register    - Register page
```

### Auth Routes (POST)

```
POST /login/doctor        - Authenticate doctor
POST /login/patient       - Authenticate patient
POST /register/doctor     - Create doctor account
POST /register/patient    - Create patient account
POST /logout              - Logout (requires auth)
```

### Protected Routes

```
GET /doctor/dashboard     - Doctor dashboard (auth:doctor required)
GET /patient/dashboard    - Patient dashboard (auth:patient required)
GET /doctor/*             - All doctor routes
GET /patient/*            - All patient routes
```

---

## 🔑 Test Credentials

### Doctor Account

```
Email:     doctor@example.com
Password:  password
Name:      Dr. Ahmed Hassan
Specialty: Cardiology
License:   DOC-001
```

### Patient Account

```
Email:    patient@example.com
Password: password
Name:     John Doe
DOB:      1990-01-15
Gender:   Male
```

Additional test accounts seeded:

- Doctor: `doctor2@example.com` (Fatima Al-Rashid - Neurology)
- Patient: `patient2@example.com` (Sarah Johnson)

---

## 🚀 Getting Started

### 1. Start Development Server

```bash
# Terminal 1: Laravel Server
php artisan serve --host=127.0.0.1 --port=8000

# Terminal 2: Vite Dev Server
npm run dev
```

### 2. Test Doctor Login

1. Visit `http://localhost:8000`
2. Click "Log in"
3. Select **Doctor** role
4. Enter: `doctor@example.com` / `password`
5. Click "Sign In"
6. Should see Doctor Dashboard

### 3. Test Patient Login

1. Visit `http://localhost:8000`
2. Click "Log in"
3. Select **Patient** role
4. Enter: `patient@example.com` / `password`
5. Click "Sign In"
6. Should see Patient Dashboard

### 4. Test Logout

1. Click profile dropdown (top right)
2. Click "Logout"
3. Should redirect to home page

---

## 📁 File Structure

### Backend Controllers

```
app/Http/Controllers/Auth/
└── AuthController.php
    ├── registerDoctor()    - POST /register/doctor
    ├── registerPatient()   - POST /register/patient
    ├── loginDoctor()       - POST /login/doctor
    ├── loginPatient()      - POST /login/patient
    └── logout()            - POST /logout
```

### Frontend Pages

```
resources/js/pages/auth/
├── Login.vue             - Login with role selection
└── Register.vue          - Register with role-specific fields

resources/js/layouts/
└── AppLayout.vue         - Updated logout endpoint
```

### Configuration

```
config/auth.php            - Doctor/Patient guards & providers
routes/web.php             - All routes
```

---

## 🔄 Authentication Flow Diagram

```
┌─────────────────────────────────────────────────────────────┐
│                     Welcome Page                             │
└─────────────────────────────────────────────────────────────┘
                ↓                                    ↓
        ┌──────────────┐                   ┌──────────────┐
        │  Log In      │                   │  Sign Up     │
        └──────────────┘                   └──────────────┘
             ↓                                    ↓
    ┌─────────────────┐                 ┌─────────────────┐
    │ Select Role     │                 │ Select Role     │
    │ Doctor/Patient  │                 │ Doctor/Patient  │
    └─────────────────┘                 └─────────────────┘
             ↓                                    ↓
    ┌─────────────────────────────────────────────────────────┐
    │         Email & Password Form                           │
    └─────────────────────────────────────────────────────────┘
             ↓                                    ↓
    ┌──────────────────┐              ┌──────────────────┐
    │ POST /login/     │              │ POST /register/  │
    │ doctor|patient   │              │ doctor|patient   │
    └──────────────────┘              └──────────────────┘
             ↓                                    ↓
    ┌──────────────────┐              ┌──────────────────┐
    │ AuthController   │              │ AuthController   │
    │ Validate & Login │              │ Create & Login   │
    └──────────────────┘              └──────────────────┘
             ↓                                    ↓
    ┌──────────────────┐              ┌──────────────────┐
    │ Doctor/Patient   │              │ Doctor/Patient   │
    │ Guard Login      │              │ Guard Login      │
    └──────────────────┘              └──────────────────┘
             ↓                                    ↓
    ┌──────────────────────────────────────────────────────────┐
    │ Redirect to Dashboard (/doctor/dashboard or             │
    │ /patient/dashboard)                                      │
    └──────────────────────────────────────────────────────────┘
```

---

## 🛡️ Security Features

✅ Password hashing with Laravel's `Hash` facade
✅ CSRF protection on all POST requests
✅ Session-based authentication with HTTPS ready
✅ Separate guards prevent cross-role access
✅ `auth:doctor,patient` middleware protects routes
✅ Validation on all input fields

---

## 📊 Database Schema

### Doctors Table

```sql
id, name, email, password, phone, specialization,
license_number, bio, profile_image, email_verified_at,
remember_token, created_at, updated_at
```

### Patients Table

```sql
id, name, email, password, phone, date_of_birth,
gender, address, medical_history, profile_image,
email_verified_at, remember_token, created_at, updated_at
```

---

## 🔧 Configuration Files

### config/auth.php

Defines guards and providers for doctor and patient authentication.

### routes/web.php

All public, auth, doctor, and patient routes.

### app/Http/Controllers/Auth/AuthController.php

All authentication logic.

---

## 📚 Related Documentation Files

1. **AUTHENTICATION_SETUP.md** - Detailed setup guide
2. **TESTING_GUIDE.md** - Step-by-step testing instructions
3. **FORTIFY_REMOVAL_SUMMARY.md** - What changed and why

---

## ⚠️ Important Notes

### Session Storage

- Sessions stored in: `storage/framework/sessions/`
- Default timeout: 120 minutes
- Configure in: `config/session.php`

### Validation Rules

```php
Doctor:
- name: required|string|max:255
- email: required|email|unique:doctors
- password: required|string|min:8|confirmed
- specialization: required|string
- license_number: required|unique:doctors

Patient:
- name: required|string|max:255
- email: required|email|unique:patients
- password: required|string|min:8|confirmed
- date_of_birth: required|date
- gender: required|in:male,female,other
```

### Middleware

```php
// Protect both doctor and patient routes
Route::middleware('auth:doctor,patient')->group(function () {
    // Routes here require either doctor or patient authentication
});
```

---

## 🎯 Next Steps (Optional)

If you need to extend the system:

1. **Add Email Verification**
    - Create `EmailVerification` action
    - Add `verified` middleware to protected routes

2. **Add Password Reset**
    - Create password reset tokens table
    - Create password reset mailable
    - Add reset routes and controller

3. **Add API Authentication**
    - Install Laravel Sanctum
    - Create API tokens for doctor/patient
    - Use bearer token authentication

4. **Add Two-Factor Authentication**
    - Add `two_factor_secret` column
    - Create TOTP verification logic
    - Add 2FA challenge route

5. **Add Social Login**
    - Install Socialite
    - Configure OAuth providers
    - Add social login buttons

---

## 🆘 Troubleshooting

### "Session driver is not supported"

- Check `.env` has `SESSION_DRIVER=file`
- Ensure `storage/framework/sessions` exists and is writable

### "Invalid Guard"

- Verify guard name matches in `config/auth.php`
- Check middleware uses correct guard: `auth:doctor` or `auth:patient`

### Can't Login with Test Credentials

- Run: `php artisan migrate:fresh --seed`
- Verify database connection in `.env`

### CSRF Token Mismatch

- Ensure forms include `@csrf` token
- Check Laravel is serving with HTTPS in production

### Sessions Not Persisting

- Clear sessions: `rm -r storage/framework/sessions/*`
- Restart server
- Check `SESSIONS_DOMAIN` in `.env`

---

## ✨ What's Working

✅ Doctor login/registration
✅ Patient login/registration
✅ Role-based dashboard redirection
✅ Session management
✅ Logout functionality
✅ Protected routes
✅ Form validation
✅ Database seeding with test data

---

## 📞 Support

For issues or questions:

1. Check the related documentation files
2. Review `app/Http/Controllers/Auth/AuthController.php`
3. Check `routes/web.php` for route definitions
4. Verify `config/auth.php` for guard configuration

---

**System Status: ✅ PRODUCTION READY**

All authentication features implemented and tested.
