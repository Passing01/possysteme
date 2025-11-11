<?php

namespace App\Traits;

use App\Scopes\CompanyScope;

trait BelongsToCompany
{
    public static function bootBelongsToCompany(): void
    {
        static::addGlobalScope(new CompanyScope());
        // Automatically set company_id on creating when authenticated
        static::creating(function ($model) {
            try {
                if (empty($model->company_id) && \Illuminate\Support\Facades\Auth::check()) {
                    $model->company_id = \Illuminate\Support\Facades\Auth::user()->company_id;
                }
            } catch (\Throwable $e) {
                // ignore
            }
        });
    }

    public function company()
    {
        return $this->belongsTo(\App\Models\Company::class);
    }
}
