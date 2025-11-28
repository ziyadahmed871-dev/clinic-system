<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\ScanSubmission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create test doctors
        $doctor1 = Doctor::create([
            'name' => 'Dr. Ahmed Hassan',
            'email' => 'doctor@example.com',
            'password' => Hash::make('password'),
            'phone' => '01234567890',
            'specialization' => 'Cardiology',
            'license_number' => 'DOC-001',
            'bio' => 'Experienced cardiologist with 10+ years of practice',
        ]);

        $doctor2 = Doctor::create([
            'name' => 'Dr. Fatima Al-Rashid',
            'email' => 'doctor2@example.com',
            'password' => Hash::make('password'),
            'phone' => '01234567891',
            'specialization' => 'Neurology',
            'license_number' => 'DOC-002',
            'bio' => 'Specialist in neurology and sleep disorders',
        ]);

        // Create test patients
        $patient1 = Patient::create([
            'name' => 'John Doe',
            'email' => 'patient@example.com',
            'password' => Hash::make('password'),
            'phone' => '01234567892',
            'date_of_birth' => '1990-01-15',
            'gender' => 'male',
            'address' => '123 Main Street, Cairo',
            'medical_history' => 'Hypertension, Diabetes Type 2',
        ]);

        $patient2 = Patient::create([
            'name' => 'Sarah Johnson',
            'email' => 'patient2@example.com',
            'password' => Hash::make('password'),
            'phone' => '01234567893',
            'date_of_birth' => '1985-05-20',
            'gender' => 'female',
            'address' => '456 Oak Avenue, Giza',
            'medical_history' => 'Asthma, Allergies',
        ]);

        // Create test appointments
        $appointment1 = Appointment::create([
            'doctor_id' => $doctor1->id,
            'patient_id' => $patient1->id,
            'appointment_date' => now()->addDay()->format('Y-m-d H:i:s'),
            'appointment_time' => '10:00',
            'reason' => 'Regular Checkup',
            'status' => 'pending',
            'notes' => 'Patient complaining of chest discomfort',
        ]);

        $appointment2 = Appointment::create([
            'doctor_id' => $doctor2->id,
            'patient_id' => $patient2->id,
            'appointment_date' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'appointment_time' => '14:30',
            'reason' => 'Migraine Management',
            'status' => 'pending',
            'notes' => 'Follow-up on migraine treatment',
        ]);

        // Create test prescriptions
        Prescription::create([
            'doctor_id' => $doctor1->id,
            'patient_id' => $patient1->id,
            'appointment_id' => $appointment1->id,
            'medications' => json_encode([
                ['name' => 'Aspirin', 'dosage' => '100mg'],
                ['name' => 'Atorvastatin', 'dosage' => '20mg'],
            ]),
            'dosage' => '1 tablet',
            'frequency' => 'Once daily',
            'duration' => '30 days',
            'instructions' => 'Take with food',
            'status' => 'active',
            'prescribed_date' => now(),
        ]);

        // Create test scans
        ScanSubmission::create([
            'patient_id' => $patient1->id,
            'appointment_id' => $appointment1->id,
            'file_path' => 'scans/patient1/scan1.pdf',
            'file_name' => 'chest_xray.pdf',
            'file_type' => 'pdf',
            'scan_type' => 'chest_xray',
            'status' => 'pending',
            'uploaded_date' => now(),
        ]);

        ScanSubmission::create([
            'patient_id' => $patient2->id,
            'appointment_id' => $appointment2->id,
            'file_path' => 'scans/patient2/scan1.pdf',
            'file_name' => 'brain_mri.pdf',
            'file_type' => 'pdf',
            'scan_type' => 'brain_mri',
            'ai_analysis_result' => json_encode(['finding' => 'normal', 'notes' => 'No abnormalities detected']),
            'ai_confidence' => 0.95,
            'status' => 'analyzed',
            'uploaded_date' => now()->subDay(),
        ]);
    }
}
