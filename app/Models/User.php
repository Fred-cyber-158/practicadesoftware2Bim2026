<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes; // IMPORTANTE

class User extends Authenticatable
{
    use HasFactory, SoftDeletes; // Activar SoftDeletes

    protected $fillable = ['name', 'email', 'password', 'rol', 'foto'];
    protected $hidden = ['password', 'remember_token'];
}