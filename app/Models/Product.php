<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

     protected $fillable = [
        'name',
        'quantity',
        'min_stock',
        'price',
        'category_id',
        'history',
    ];
    public function getRouteKeyName(): string
    {
        return 'name';
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    function isAvailable($amount) { return $this->quantity >= $amount; }


    public function movements()
    {
        return $this->hasMany(StocTransactions::class);
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }


}
