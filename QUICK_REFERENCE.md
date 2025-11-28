# ⚡ Quick Reference Card

**Clinic Management System - Session-Based Web App with Inertia.js**

---

## 🚀 Start Development (3 Minutes)

```powershell
# 1. Navigate to project
cd "d:\Ziyad Graduation Project\clinic"

# 2. Install dependencies
composer install
npm install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Database
php artisan migrate:fresh --seed

# 5. Start servers (2 terminals)
# Terminal 1 - Laravel
php artisan serve
# → http://localhost:8000

# Terminal 2 - Vite (frontend HMR)
npm run dev
```

---

## 🔐 Authentication Routes (Session-Based)

### Login Routes

```
GET    /login                    Show login page
POST   /login/doctor             Doctor login (AuthController@loginDoctor)
POST   /login/patient            Patient login (AuthController@loginPatient)
```

### Register Routes

```
GET    /register                 Show register page
POST   /register/doctor          Doctor registration (AuthController@registerDoctor)
POST   /register/patient         Patient registration (AuthController@registerPatient)
```

### Logout Route

```
POST   /logout                   Logout for both roles (AuthController@logout)
```

---

## 👥 Test Credentials (Ready to Use)

### Doctor Account

```
Email:        doctor@example.com
Password:     password
Specialization: Cardiology
```

### Doctor Account #2

```
Email:        doctor2@example.com
Password:     password
Specialization: Neurology
```

### Patient Account

```
Email:        patient@example.com
Password:     password
DOB:          1990-01-15
Gender:       Male
```

### Patient Account #2

```
Email:        patient2@example.com
Password:     password
DOB:          1985-05-20
Gender:       Female
```

---

## 📊 Database

### Quick Commands

```powershell
# Fresh database with seeding (resets all data)
php artisan migrate:fresh --seed

# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Seed test data only
php artisan db:seed

# Interactive shell (Tinker)
php artisan tinker
```

### Create Test Data (in tinker)

```php
# Doctor
>>> Doctor::factory()->create(['email' => 'doc@clinic.com', 'password' => bcrypt('pass123')])

# Patient
>>> Patient::factory()->create(['email' => 'pat@clinic.com', 'password' => bcrypt('pass123')])

# Appointment
>>> Appointment::factory(5)->create()

# List all
>>> Doctor::all()
>>> Patient::all()
>>> exit
```

---

## 🏗️ Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   └── Auth/
│   │       └── AuthController.php        ← Login/Register/Logout logic
│   ├── Middleware/
│   └── Requests/
├── Models/
│   ├── Doctor.php                        Extends Authenticatable
│   ├── Patient.php                       Extends Authenticatable
│   ├── User.php                          Legacy (unused)
│   ├── Appointment.php
│   ├── Prescription.php
│   └── ...
├── Providers/
│   └── AppServiceProvider.php

resources/
├── js/
│   ├── pages/
│   │   └── auth/
│   │       ├── Login.vue                 ← Role selection UI
│   │       └── Register.vue              ← Role-specific fields
│   ├── layouts/
│   │   └── AppLayout.vue                 ← Main authenticated layout
│   ├── components/
│   └── app.ts
├── views/
│   └── app.blade.php                     ← Inertia root template

routes/
└── web.php                               ← All page routes

database/
├── migrations/                           8 migrations total
├── factories/                            Factories for testing
└── seeders/
    └── DatabaseSeeder.php                Creates test data

config/
├── auth.php                              ← Guards & Providers config
├── inertia.php                           ← Inertia.js config
└── ...
```

---

## 🔑 Authentication System

### Guards & Providers

```php
// config/auth.php

'guards' => [
    'doctor' => [
        'driver'   => 'session',
        'provider' => 'doctors',
    ],
    'patient' => [
        'driver'   => 'session',
        'provider' => 'patients',
    ],
],

'providers' => [
    'doctors' => [
        'driver' => 'eloquent',
        'model'  => App\Models\Doctor::class,
    ],
    'patients' => [
        'driver' => 'eloquent',
        'model'  => App\Models\Patient::class,
    ],
],
```

### How It Works

1. **Login Page** - User selects Doctor or Patient role
2. **Form Submission** - POSTs to `/login/doctor` or `/login/patient`
3. **AuthController** - Validates & authenticates with correct guard
4. **Session Created** - Encrypted session stored (file driver)
5. **Redirect** - Auto-redirects to `/doctor/dashboard` or `/patient/dashboard`
6. **Protected Routes** - Middleware checks `auth:doctor` or `auth:patient`

---

## 📁 Key Files

### Authentication Controller

```
app/Http/Controllers/Auth/AuthController.php
├── registerDoctor()      Validate & create Doctor account
├── registerPatient()     Validate & create Patient account
├── loginDoctor()         Authenticate Doctor via doctor guard
├── loginPatient()        Authenticate Patient via patient guard
└── logout()              Clear session & redirect
```

### Frontend Pages

```
resources/js/pages/auth/
├── Login.vue             Role selection tabs + form
└── Register.vue          Role selection + conditional fields

resources/js/layouts/
└── AppLayout.vue         Main layout with navigation & logout
```

### Routes

```
routes/web.php
├── Auth Routes (public)
├── Doctor Routes (auth:doctor middleware)
├── Patient Routes (auth:patient middleware)
└── Dashboard redirect
```

---

## 🧪 Testing Locally

### 1. Manual Testing

```
1. Open http://localhost:8000
2. Click "Log in"
3. Select Doctor or Patient
4. Enter: doctor@example.com / password
5. Verify redirected to /doctor/dashboard
6. Click Logout (top-right menu)
7. Verify redirected to /
```

### 2. Test Both Roles Simultaneously

```
Terminal 1: Open Incognito Window
  → Login as doctor@example.com
  → See doctor dashboard

Terminal 2: Open Regular Window
  → Login as patient@example.com
  → See patient dashboard

Both can access simultaneously (separate sessions)
```

### 3. Check Session Files

```powershell
# Session files stored here:
Get-ChildItem storage/framework/sessions/

# Each logged-in user has one session file
# Session expires after 120 minutes of inactivity
```

---

## ⚠️ Common Issues & Solutions

| Issue                     | Cause                        | Solution                                            |
| ------------------------- | ---------------------------- | --------------------------------------------------- |
| 419 Page Expired          | CSRF token invalid           | Ensure CSRF middleware enabled, reload page         |
| 401 Unauthorized          | Not logged in or wrong guard | Check you're on correct role's dashboard            |
| Session not persisting    | File permissions             | Run: `php artisan storage:link`                     |
| Database connection error | .env not set                 | Copy .env.example to .env, run artisan key:generate |
| Vite assets not loading   | Dev server not running       | Open 2nd terminal, run: `npm run dev`               |
| Logout fails              | Session corrupted            | Clear browser cookies, log in again                 |

---

## 💡 Pro Tips

- **Development Mode:** Run `npm run dev` in 2nd terminal for hot reload
- **Production Build:** Run `npm run build` before deployment
- **Database:** Use `php artisan migrate:fresh --seed` carefully (deletes all data)
- **Logs:** Check errors in `storage/logs/laravel.log`
- **Tinker Exploration:** Use `php artisan tinker` to query database directly
- **Debug:** Set `APP_DEBUG=true` in .env for detailed errors
- **Session Directory:** Must be writable: `storage/framework/sessions/`

---

## 🔗 HTTP Status Codes

```
200 OK                 Successful request
302 Found              Redirect (after login/logout)
400 Bad Request        Invalid form data
401 Unauthorized       Not authenticated / wrong guard
403 Forbidden          Authenticated but no permission
404 Not Found          Page/route doesn't exist
419 Page Expired       CSRF token invalid or session expired
422 Unprocessable      Validation errors (see response)
500 Server Error       Check storage/logs/laravel.log
```

---

## 🚀 Deployment Steps

```powershell
# 1. Build frontend
npm run build

# 2. Upload to server (via FTP/Git)
# Ensure .env is production config

# 3. Install dependencies
composer install --no-dev

# 4. Optimize
php artisan config:cache
php artisan route:cache

# 5. Run migrations
php artisan migrate --force

# 6. Set permissions
chmod -R 775 storage bootstrap/cache

# 7. Restart PHP-FPM / Web server
```

---

## 📚 Documentation Map

```
Quick Reference (this file)
    ↓
Need more details?
AUTHENTICATION_SETUP.md   ← Read this for full setup guide
    ↓
Want to test?
TESTING_GUIDE.md          ← Testing instructions
    ↓
Need architecture?
COMPLETE_AUTH_GUIDE.md    ← Complete system documentation
    ↓
What changed from Fortify?
FORTIFY_REMOVAL_SUMMARY.md ← Before/after comparison
```

---

## 🔄 Request/Response Flow

```
User Browser
    ↓
GET /login
    ↓
Show Login.vue (role selection)
    ↓
User selects Doctor → POST /login/doctor
    ↓
AuthController@loginDoctor
├─ Validate email & password
├─ Auth::guard('doctor')->attempt()
├─ Session created (encrypted)
├─ Session stored in storage/framework/sessions/
    ↓
302 Redirect → /doctor/dashboard
    ↓
Check middleware auth:doctor
    ↓
AppLayout.vue renders with role-specific navigation
```

---

## 📞 File Locations

```
.env                              Environment config
routes/web.php                    All routes
config/auth.php                   Guards & providers
app/Http/Controllers/Auth/        Authentication logic
resources/js/pages/auth/          Login/Register pages
resources/js/layouts/             Main layout
storage/framework/sessions/       Session files
storage/logs/laravel.log          Application logs
```

---

## ✅ Checklist Before Going Live

- [ ] Test doctor login/logout
- [ ] Test patient login/logout
- [ ] Verify role-specific dashboards show correct data
- [ ] Check form validation (required fields)
- [ ] Test logout from both roles
- [ ] Verify database has no errors (migrate:fresh --seed)
- [ ] Check .env production settings
- [ ] Run npm run build
- [ ] Set correct file permissions
- [ ] Test on different browsers

---

**Last Updated:** December 2025

**Architecture:** Laravel 12 + Vue 3 + Inertia.js + Session-Based Auth

**Current Status:** ✅ Production Ready
