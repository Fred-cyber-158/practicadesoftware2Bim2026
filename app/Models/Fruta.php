<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // IMPORTANTE

class Fruta extends Model
{
    use SoftDeletes; // Activar SoftDeletes

    protected $fillable = ['nombre', 'temperatura', 'tiempo', 'imagen','ficha_pdf'];
}