<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    use \App\Traits\BelongsToCompany;

    protected $fillable = [
        'barcode', 'name', 'price', 'quantity', 'status', 'category_id', 'company_id'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }
}
