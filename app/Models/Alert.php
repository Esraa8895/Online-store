<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $fillable = [
        'product_id',
        'message',
        'status',
        'opened_at',
        'closed_at',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
