<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerProfile extends Model
{
    protected $fillable = [
        'user_id',
        'store_name',
        'store_description',
        'store_banner',
        'whatsapp_number',
        'store_city',
        'rating',
        'total_sales',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
