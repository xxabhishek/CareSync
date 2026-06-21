<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]
            ->forgetCachedPermissions();

        /*
        |--------------------------------------------------------------------------
        | Roles
        |--------------------------------------------------------------------------
        */

        $superAdmin  = Role::findByName('Super Admin');
        $clinicAdmin = Role::findByName('Clinic Admin');
        $doctor      = Role::findByName('Doctor');
        $assistant   = Role::findByName('Assistant');

        /*
        |--------------------------------------------------------------------------
        | Super Admin
        |--------------------------------------------------------------------------
        */

        $superAdmin->syncPermissions(
            Permission::all()
        );

        /*
        |--------------------------------------------------------------------------
        | Clinic Admin
        |--------------------------------------------------------------------------
        */

        $clinicAdmin->syncPermissions([

            'view_dashboard',

            'create_patient',
            'edit_patient',
            'view_patient',
            'delete_patient',

            'create_appointment',
            'edit_appointment',
            'view_appointment',
            'cancel_appointment',

            'create_consultation',
            'edit_consultation',
            'view_consultation',

            'create_prescription',
            'edit_prescription',
            'view_prescription',
            'print_prescription',

            'create_bill',
            'edit_bill',
            'view_bill',
            'delete_bill',

            'create_followup',
            'edit_followup',
            'view_followup',

            'view_reports',
            'export_reports',

            'create_user',
            'edit_user',
            'delete_user',
            'view_user',
            'assign_role',

            'manage_clinic',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Doctor
        |--------------------------------------------------------------------------
        */

        $doctor->syncPermissions([

            'view_dashboard',

            'view_patient',

            'view_appointment',

            'create_consultation',
            'edit_consultation',
            'view_consultation',

            'create_prescription',
            'edit_prescription',
            'view_prescription',
            'print_prescription',

            'create_followup',
            'edit_followup',
            'view_followup',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Assistant
        |--------------------------------------------------------------------------
        */

        $assistant->syncPermissions([

            'view_dashboard',

            'create_patient',
            'edit_patient',
            'view_patient',

            'create_appointment',
            'edit_appointment',
            'view_appointment',
            'cancel_appointment',

            'create_bill',
            'view_bill',

            'view_followup',
        ]);
    }
}
