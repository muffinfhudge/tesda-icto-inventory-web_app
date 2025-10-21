<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;
    protected $table = 'vendors';
    protected $primaryKey = 'VendorID';
    protected $fillable = ['VendorName', 'ContactInfo', 'WarrantyInfo'];

    public function assets()
    {
        return $this->hasMany(Asset::class, 'VendorID', 'VendorID');
    }

    public function licenses()
    {
        return $this->hasMany(License::class, 'VendorID', 'VendorID');
    }
}