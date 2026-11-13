<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'question',
        'A',
        'B',
        'C',
        'D',
        'answer',
        'activity_id',
        'modelo_3d_id',
        'lat',
        'lon',
        'order_position'
    ];

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
}
