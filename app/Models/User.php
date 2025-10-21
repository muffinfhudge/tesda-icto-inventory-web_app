<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $table = 'users';
    protected $primaryKey = 'UserID';
    protected $fillable = ['FirstName', 'LastName', 'EmployeeID', 'email', 'DivisionID', 'RoleID'];

    // Relationships (Many-to-One FK relationships)
    public function division()
    {
        return $this->belongsTo(Division::class, 'DivisionID', 'DivisionID');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'RoleID', 'RoleID');
    }

    // Example of Assignment relationship
    public function assignments()
    {
        // One User can be the custodian for Many Assignment transactions [cite: 64]
        return $this->hasMany(AssetAssignment::class, 'UserID', 'UserID');
    }
}