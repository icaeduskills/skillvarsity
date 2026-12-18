<?php

namespace App\Trait;

use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    protected static function bootLogsActivity()
    {
        static::created(function ($model) {
            self::logActivity($model, 'created');
        });

        static::updated(function ($model) {
            self::logActivity($model, 'updated');
        });

        static::deleted(function ($model) {
            self::logActivity($model, 'deleted');
        });
    }

    protected static function logActivity($model, $action)
    {
        if (Auth::check()) {
            Activity::create([
                'user_id' => Auth::id(),
                'model' => class_basename($model),
                'row_id' => $model->getKey(),
                'action' => $action,
            ]);
        }
    }
}
