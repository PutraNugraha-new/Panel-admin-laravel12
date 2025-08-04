<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Departement extends Model
{
    use HasFactory, Notifiable, HasRoles, HasApiTokens, LogsActivity, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'head_user_id',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get all users in this department
     */
    public function users()
    {
        return $this->hasMany(User::class, 'department_id');
    }

    /**
     * Get active users only
     */
    public function activeUsers()
    {
        return $this->hasMany(User::class, 'department_id')->whereNull('deleted_at');
    }

    /**
     * Get the head/leader of this department
     */
    public function head()
    {
        return $this->belongsTo(User::class, 'head_user_id');
    }
}
