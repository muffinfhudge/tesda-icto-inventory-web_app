<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. USERS (Employees/Custodians) [cite: 22, 43]
        Schema::create('users', function (Blueprint $table) {
            $table->id('UserID'); // [cite: 45]
            $table->string('FirstName', 50); // [cite: 45]
            $table->string('LastName', 50); // [cite: 45]
            $table->string('EmployeeID', 20)->unique(); // TESDA Employee ID (Unique) [cite: 45]
            $table->string('email')->unique();
            $table->foreignId('DivisionID')->references('DivisionID')->on('divisions'); // [cite: 45]
            $table->foreignId('RoleID')->references('RoleID')->on('roles'); // [cite: 45]
            $table->timestamps();
        });

        // 2. ASSETS (Physical Hardware) [cite: 19, 37]
        Schema::create('assets', function (Blueprint $table) {
            $table->id('AssetID'); // [cite: 39]
            $table->string('DeviceName', 100); // [cite: 39]
            $table->string('AssetTag', 50)->unique(); // TESDA Property No. [cite: 39]
            $table->string('SerialNo', 100)->unique(); // [cite: 39]
            $table->string('Manufacturer', 100); // [cite: 39]
            $table->string('ModelNumber', 100); // [cite: 39]
            $table->foreignId('StatusID')->references('StatusID')->on('statuses'); // [cite: 39]
            $table->foreignId('LocationID')->references('LocationID')->on('locations'); // [cite: 39]
            $table->date('PurchaseDate'); // [cite: 39]
            $table->decimal('Cost', 10, 2); // [cite: 39]
            $table->foreignId('VendorID')->references('VendorID')->on('vendors'); // [cite: 39]
            $table->date('ProcurementDate'); // [cite: 39]
            $table->date('ExpectedRetirementDate')->nullable(); // [cite: 39]
            $table->timestamps();
        });

        // 3. LICENSES (Software Licenses) [cite: 21, 40]
        Schema::create('licenses', function (Blueprint $table) {
            $table->id('LicenseID'); // [cite: 42]
            $table->string('SoftwareName', 150); // [cite: 42]
            $table->text('LicenseKey'); // Stored Securely [cite: 42]
            $table->date('StartDate'); // [cite: 42]
            $table->date('ExpirationDate')->nullable(); // Track Expiration Dates [cite: 7, 42]
            $table->date('PurchaseDate'); // [cite: 42]
            $table->foreignId('VendorID')->references('VendorID')->on('vendors'); // [cite: 42]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('licenses');
        Schema::dropIfExists('assets');
        Schema::dropIfExists('users');
    }
};