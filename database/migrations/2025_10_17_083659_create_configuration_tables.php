<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. ROLES (Defines user access levels) [cite: 34, 45, 61]
        Schema::create('roles', function (Blueprint $table) {
            $table->id('RoleID'); // [cite: 45]
            $table->string('RoleName', 50)->unique(); // [cite: 61]
            $table->text('Description')->nullable(); // Helper field
            $table->timestamps();
        });

        // 2. DIVISIONS (Organizational Units) [cite: 33, 45, 61]
        Schema::create('divisions', function (Blueprint $table) {
            $table->id('DivisionID'); // [cite: 45]
            $table->string('DivisionName', 100)->unique(); // [cite: 61]
            $table->timestamps();
        });

        // 3. STATUSES (Asset Lifecycle Stages) [cite: 31, 39, 61]
        Schema::create('statuses', function (Blueprint $table) {
            $table->id('StatusID'); // [cite: 39]
            $table->string('StatusName', 50)->unique(); // [cite: 61]
            $table->timestamps();
        });

        // 4. VENDORS (Suppliers) [cite: 32, 39, 42, 61]
        Schema::create('vendors', function (Blueprint $table) {
            $table->id('VendorID'); // [cite: 39]
            $table->string('VendorName', 150)->unique(); // [cite: 61]
            $table->string('ContactInfo')->nullable(); // [cite: 61]
            $table->text('WarrantyInfo')->nullable(); // [cite: 61]
            $table->timestamps();
        });

        // 5. LOCATIONS (Physical or Organizational Locations) [cite: 30, 39, 49, 61]
        Schema::create('locations', function (Blueprint $table) {
            $table->id('LocationID'); // [cite: 39]
            $table->string('LocationName', 100); // [cite: 61]
            $table->string('Room', 50)->nullable(); // [cite: 61]
            $table->string('Desk', 50)->nullable(); // [cite: 61]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('locations');
        Schema::dropIfExists('vendors');
        Schema::dropIfExists('statuses');
        Schema::dropIfExists('divisions');
        Schema::dropIfExists('roles');
    }
};