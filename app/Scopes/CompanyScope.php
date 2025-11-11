<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class CompanyScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        try {
            if (Auth::check() && Auth::user()->company_id) {
                $builder->where($model->getTable().'.company_id', Auth::user()->company_id);
            }
        } catch (\Throwable $e) {
            // In non-HTTP contexts (artisan, seeding) or if Auth isn't available, do nothing.
        }
    }
}
