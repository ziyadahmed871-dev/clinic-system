# Authentication Testing Guide

## Quick Start

### 1. Start Development Server

```bash
php artisan serve
npm run dev
```

Visit: http://localhost:8000

### 2. Login Test

#### Doctor Login

1. Click "Log in" on welcome page
2. Select **Doctor** role (button should highlight)
3. Enter credentials:
    - Email: `doctor@example.com`
    - Password: `password`
4. Click "Sign In"
5. Should redirect to `/doctor/dashboard`

#### Patient Login

1. Click "Log in" on welcome page
2. Select **Patient** role (button should highlight)
3. Enter credentials:
    - Email: `patient@example.com`
    - Password: `password`
4. Click "Sign In"
5. Should redirect to `/patient/dashboard`

### 3. Register Test

#### Doctor Registration

1. Click "Sign up" on welcome page or login page
2. Select **Doctor** role
3. Fill in form:
    - Name: Doctor Name
    - Email: newemail@example.com
    - Phone: 01234567890
    - Specialization: Cardiology
    - License Number: DOC-NEW001
    - Password: password123
    - Confirm Password: password123
4. Click "Create account"
5. Should redirect to `/doctor/dashboard`

#### Patient Registration

1. Click "Sign up" on welcome page or login page
2. Select **Patient** role
3. Fill in form:
    - Name: Patient Name
    - Email: patient_new@example.com
    - Phone: 01234567890
    - Date of Birth: 1995-05-15
    - Gender: Choose one
    - Password: password123
    - Confirm Password: password123
4. Click "Create account"
5. Should redirect to `/patient/dashboard`

### 4. Logout Test

1. Logged in user
2. Click avatar/profile dropdown (top right)
3. Click "Logout"
4. Should redirect to home page (`/`)
5. Should be able to login again

## Expected Behaviors

### Role Selection

- Both login and register pages show Doctor/Patient buttons
- Selected role should highlight in blue
- Switching role should update the form immediately

### Form Validation

- Both forms should validate email uniqueness by role
- Password fields should require 8+ characters
- Password confirmation should match

### Error Handling

- Invalid credentials should show "The provided credentials are invalid"
- Duplicate email should show email validation error
- Missing required fields should show field-specific errors

### Navigation

- Doctor dashboard at `/doctor/dashboard` with doctor-specific nav
- Patient dashboard at `/patient/dashboard` with patient-specific nav
- Unauthorized access to opposite role dashboard should redirect

## Key Endpoints

**Auth Routes:**

- `GET /login` - Show login page
- `GET /register` - Show register page
- `POST /login/doctor` - Doctor login
- `POST /login/patient` - Patient login
- `POST /register/doctor` - Doctor registration
- `POST /register/patient` - Patient registration
- `POST /logout` - Logout both guards

**Dashboard Routes:**

- `GET /doctor/dashboard` - Doctor dashboard (requires auth:doctor)
- `GET /patient/dashboard` - Patient dashboard (requires auth:patient)
- `GET /dashboard` - Generic redirect based on role

## Database

Fresh seeding creates:

- 1 Doctor: Ahmed Hassan (doctor@example.com)
- 1 Doctor: Fatima Al-Rashid (doctor2@example.com)
- 1 Patient: John Doe (patient@example.com)
- 1 Patient: Sarah Johnson (patient2@example.com)
- Appointments, Prescriptions, and Scans for testing

## Troubleshooting

### "Page Not Found" on Login/Register

- Check that web routes are loaded
- Verify `/login` and `/register` routes in `routes/web.php`

### "Invalid Guard" Error

- Check that `auth:doctor,patient` middleware is used
- Verify guards are defined in `config/auth.php`

### Can't Login with Test Credentials

- Run `php artisan migrate:fresh --seed`
- Check database has doctors and patients tables
- Verify hashed passwords in database

### Session Not Persisting

- Check `SESSIONS_DRIVER=file` in `.env`
- Clear sessions: `rm -r storage/framework/sessions/*`
- Ensure `storage/framework/sessions` is writable

## File Structure

```
app/Http/Controllers/Auth/
  └── AuthController.php          # Login/Register/Logout logic

config/
  └── auth.php                    # Doctor/Patient guards & providers

routes/
  └── web.php                     # Auth routes

resources/js/pages/auth/
  ├── Login.vue                   # Login with role selection
  └── Register.vue                # Register with role selection

database/seeders/
  └── DatabaseSeeder.php          # Create test accounts
```
