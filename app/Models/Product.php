<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'category_id',
        'stock_count',
        'min_stock',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function stockTransactions()
    {
        return $this->hasMany(Stock_Transaction::class);
    }
    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }
}
