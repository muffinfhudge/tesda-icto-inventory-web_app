<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    use HasFactory;
    protected $table = 'divisions';
    protected $primaryKey = 'DivisionID';
    protected $fillable = ['DivisionName'];

    public function users()
    {
        return $this->hasMany(User::class, 'DivisionID', 'DivisionID');
    }
}