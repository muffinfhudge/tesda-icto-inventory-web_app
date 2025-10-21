<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;
    protected $table = 'assets';
    protected $primaryKey = 'AssetID';
    protected $fillable = [
        'DeviceName', 'AssetTag', 'SerialNo', 'Manufacturer', 'ModelNumber',
        'StatusID', 'LocationID', 'PurchaseDate', 'Cost', 'VendorID',
        'ProcurementDate', 'ExpectedRetirementDate'
    ];

    // Relationships (Many-to-One FK relationships)
    public function status()
    {
        return $this->belongsTo(Status::class, 'StatusID', 'StatusID');
    }

    public function location()
    {
        return $this->belongsTo(Location::class, 'LocationID', 'LocationID');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'VendorID', 'VendorID');
    }

    // Many-to-Many Relationship with Licenses
    public function licenses()
    {
        //[cite_start]//error Resolved by the ASSET_LICENSES junction table [cite: 64]
        return $this->belongsToMany(License::class, 'asset_licenses', 'AssetID', 'LicenseID');
    }
}