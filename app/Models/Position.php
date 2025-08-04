<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Position extends Model
{
    use HasFactory, Notifiable, HasRoles, HasApiTokens, LogsActivity, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'level',
        'max_trip_budget',
        'description',
        'is_active'
    ];

    protected $casts = [
        'level' => 'integer',
        'max_trip_budget' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Get all users with this position
     */
    public function users()
    {
        return $this->hasMany(User::class, 'position_id');
    }

    /**
     * Get active users only
     */
    public function activeUsers()
    {
        return $this->hasMany(User::class, 'position_id')->whereNull('deleted_at');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByLevel($query, $level)
    {
        return $query->where('level', $level);
    }

    public function scopeCanApprove($query, $maxBudget = null)
    {
        if ($maxBudget) {
            return $query->where('max_trip_budget', '>=', $maxBudget);
        }
        return $query->whereNotNull('max_trip_budget');
    }
}
