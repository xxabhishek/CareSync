<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [

            // Dashboard
            'view_dashboard',

            // Patients
            'create_patient',
            'edit_patient',
            'view_patient',
            'delete_patient',

            // Appointments
            'create_appointment',
            'edit_appointment',
            'view_appointment',
            'cancel_appointment',

            // Consultations
            'create_consultation',
            'edit_consultation',
            'view_consultation',

            // Prescriptions
            'create_prescription',
            'edit_prescription',
            'view_prescription',
            'print_prescription',

            // Billing
            'create_bill',
            'edit_bill',
            'view_bill',
            'delete_bill',

            // Followups
            'create_followup',
            'edit_followup',
            'view_followup',

            // Reports
            'view_reports',
            'export_reports',

            // User Management
            'create_user',
            'edit_user',
            'delete_user',
            'view_user',
            'assign_role',

            // Clinic Settings
            'manage_clinic',

            // Subscription
            'manage_subscription',
        ];

        foreach ($permissions as $permission) {

            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }
    }
}
