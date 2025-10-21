<?php

use App\Models\License;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

class LicenseFactory extends Factory
{
    protected $model = License::class;

    public function definition(): array
    {
        $vendorIds = Vendor::pluck('VendorID')->toArray(); // [cite: 42]
        $startDate = $this->faker->dateTimeBetween('-2 years', 'now');

        return [
            'SoftwareName' => $this->faker->randomElement(['Microsoft Office', 'Adobe Creative Cloud', 'Antivirus Pro', 'SQL Server License']), // [cite: 42]
            'LicenseKey' => $this->faker->uuid(), // [cite: 42]
            'StartDate' => $startDate, // [cite: 42]
            'ExpirationDate' => $this->faker->dateTimeBetween($startDate, '+3 years'), // [cite: 42]
            'PurchaseDate' => $this->faker->dateTimeBetween('-3 years', $startDate), // [cite: 42]
            'VendorID' => $this->faker->randomElement($vendorIds), // [cite: 42]
        ];
    }
}
