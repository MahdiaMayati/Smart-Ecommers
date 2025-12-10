<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'status',
        'triggered_at',
        'resolved_at',
    ];
    protected $dates = ['triggered_at', 'resolved_at'];
}
