<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modelo3D extends Model
{
    protected $table = 'modelos_3d';

    protected $fillable = ['name','glb','activity_id'];
    use HasFactory;
}
