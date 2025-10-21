<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class License extends Model
{
    use HasFactory;
    protected $table = 'licenses';
    protected $primaryKey = 'LicenseID';
    protected $fillable = [
        'SoftwareName', 'LicenseKey', 'StartDate', 'ExpirationDate', 'PurchaseDate', 'VendorID'
    ];

    // Relationships
    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'VendorID', 'VendorID');
    }

    // Many-to-Many Relationship with Assets
    public function assets()
    {
        //[cite_start]//error Resolved by the ASSET_LICENSES junction table [cite: 64]
        return $this->belongsToMany(Asset::class, 'asset_licenses', 'LicenseID', 'AssetID');
    }
}