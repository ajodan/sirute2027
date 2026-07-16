<?php

namespace App\Traits;

use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait LogsActivity
{
    protected static function bootLogsActivity()
    {
        static::created(function ($model) {
            self::logAction('Create', $model);
        });

        static::updated(function ($model) {
            self::logAction('Update', $model);
        });

        static::deleted(function ($model) {
            self::logAction('Delete', $model);
        });
    }

    protected static function logAction($action, $model)
    {
        $className = class_basename(get_class($model));
        $aksi = "{$action} {$className} ID: {$model->id}";

        LogAktivitas::create([
            'user_id' => Auth::id() ?? null,
            'aksi' => $aksi,
            'ip_address' => Request::ip()
        ]);
    }
}
