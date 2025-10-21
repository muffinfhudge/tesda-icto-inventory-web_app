<?php

use App\Models\Asset;
use App\Models\Status;
use App\Models\Location;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

class AssetFactory extends Factory
{
    protected $model = Asset::class;

    public function definition(): array
    {
        $statusIds = Status::pluck('StatusID')->toArray(); // [cite: 39]
        $locationIds = Location::pluck('LocationID')->toArray(); // [cite: 39]
        $vendorIds = Vendor::pluck('VendorID')->toArray(); // [cite: 39]
        $purchaseDate = $this->faker->dateTimeBetween('-5 years', 'now');
        $procurementDate = $this->faker->dateTimeBetween($purchaseDate, 'now');

        return [
            'DeviceName' => $this->faker->randomElement(['Desktop PC', 'Laptop', 'Network Switch', 'Server']), // [cite: 39]
            'AssetTag' => $this->faker->unique()->bothify('TESDA-?????-####'), // [cite: 39]
            'SerialNo' => $this->faker->unique()->bothify('SN-#####-??????'), // [cite: 39]
            'Manufacturer' => $this->faker->randomElement(['HP', 'Dell', 'Cisco', 'Lenovo']), // [cite: 39]
            'ModelNumber' => $this->faker->bothify('Model-##-???'), // [cite: 39]
            'StatusID' => $this->faker->randomElement($statusIds), // [cite: 39]
            'LocationID' => $this->faker->randomElement($locationIds), // [cite: 39]
            'PurchaseDate' => $purchaseDate, // [cite: 39]
            'Cost' => $this->faker->randomFloat(2, 5000, 150000), // [cite: 39]
            'VendorID' => $this->faker->randomElement($vendorIds), // [cite: 39]
            'ProcurementDate' => $procurementDate, // [cite: 39]
            'ExpectedRetirementDate' => $this->faker->dateTimeBetween('now', '+5 years'), // [cite: 39]
        ];
    }
}