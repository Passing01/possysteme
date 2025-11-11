<?php

// app/Models/Sale.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    use \App\Traits\BelongsToCompany;

    protected $fillable = [
        'user_id', 'total_amount', 'amount_paid', 'change', 
        'payment_method', 'note'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
