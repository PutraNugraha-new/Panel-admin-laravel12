<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    /**
     * Kolom yang ingin dilog.
     *
     * @var array
     */
    protected static $logAttributes = [];

    /**
     * Boot trait untuk mendaftarkan observer.
     */
    public static function bootLogsActivity()
    {
        // Log saat model dibuat
        static::created(function ($model) {
            self::logActivity('created', $model);
        });

        // Log saat model diperbarui
        static::updated(function ($model) {
            self::logActivity('updated', $model);
        });

        // Log saat model dihapus
        static::deleted(function ($model) {
            self::logActivity('deleted', $model);
        });
    }

    /**
     * Mencatat aktivitas ke tabel activity_logs.
     *
     * @param string $event
     * @param mixed $model
     * @return void
     */
    protected static function logActivity($event, $model)
    {
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => $event,
                'model_type' => get_class($model),
                'model_id' => $model->id,
                'details' => json_encode([
                    'attributes' => array_intersect_key(
                        $model->getAttributes(),
                        array_flip(static::$logAttributes)
                    ),
                    'changes' => $event === 'updated' ? $model->getChanges() : [],
                ]),
                'ip_address' => request()->ip(),
            ]);
        }
    }
}
