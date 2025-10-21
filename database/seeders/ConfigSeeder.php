<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConfigSeeder extends Seeder
{
    public function run(): void
    {
        // Seed ROLES [cite: 13, 61]
        DB::table('roles')->insert([
            ['RoleName' => 'System Administrator', 'Description' => 'Full control over the system, configuration, and security.'], // [cite: 13]
            ['RoleName' => 'IT Asset Manager', 'Description' => 'Manages the IT asset lifecycle and ensures inventory accuracy.'], // [cite: 13]
            ['RoleName' => 'IT Technician', 'Description' => 'Day-to-day operations and physical stock management.'], // [cite: 13]
            ['RoleName' => 'Auditor', 'Description' => 'Read-Only Access for compliance and full visibility into transactions.'], // [cite: 13]
            ['RoleName' => 'End User', 'Description' => 'Limited Self-Service View of assigned assets.'], // [cite: 13]
        ]);

        // Seed STATUSES [cite: 31, 61]
        DB::table('statuses')->insert([
            ['StatusName' => 'In Use'], // [cite: 31]
            ['StatusName' => 'In Storage'], // [cite: 31]
            ['StatusName' => 'In Repair'], // [cite: 31]
            ['StatusName' => 'Retired'], // [cite: 31]
            ['StatusName' => 'Disposed'], // [cite: 31]
        ]);

        // Seed DIVISIONS (Example Data) [cite: 33, 61]
        DB::table('divisions')->insert([
            ['DivisionName' => 'NITESD'], // Example [cite: 61]
            ['DivisionName' => 'Accounting'], // Example [cite: 61]
            ['DivisionName' => 'HR'], // Example
            ['DivisionName' => 'Finance'], // Example
        ]);

        // Seed VENDORS (Example Data) [cite: 32, 61]
        DB::table('vendors')->insert([
            ['VendorName' => 'Dell Philippines', 'ContactInfo' => 'sales@dell.ph', 'WarrantyInfo' => '3-Year Onsite'],
            ['VendorName' => 'Microsoft (Volume Licensing)', 'ContactInfo' => 'vl@ms.com', 'WarrantyInfo' => 'Annual Subscription'],
            ['VendorName' => 'ABC Computer Parts', 'ContactInfo' => 'contact@abc.com', 'WarrantyInfo' => '6 Months Standard'],
        ]);

        // Seed LOCATIONS (Example Data) [cite: 30, 61]
        DB::table('locations')->insert([
            ['LocationName' => 'Main Office', 'Room' => 'Server Room', 'Desk' => 'Rack A'],
            ['LocationName' => 'NITESD Office', 'Room' => 'Room 201', 'Desk' => 'IT Manager Desk'],
            ['LocationName' => 'Warehouse', 'Room' => 'Storage Cage 3', 'Desk' => 'Shelf 5'],
        ]);
    }
}
