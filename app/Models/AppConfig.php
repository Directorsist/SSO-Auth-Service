<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AppConfig extends Model
{
    protected $primaryKey = 'app_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'app_id',
        'app_name',
        'domain',
        'config',
        'status',
    ];

    protected $casts = [
        'config' => 'array',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->app_id)) {
                $model->app_id = (string) Str::uuid();
            }
        });
    }
}
