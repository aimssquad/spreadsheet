<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'can_create_forms',
        'can_create_users',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'can_create_forms' => 'boolean',
            'can_create_users' => 'boolean',
        ];
    }

    public function forms()
    {
        return $this->hasMany(Form::class, 'created_by');
    }

    public function formPermissions()
    {
        return $this->hasMany(FormPermission::class);
    }

    public function entries()
    {
        return $this->hasMany(FormEntry::class, 'created_by');
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function canCreateForms()
    {
        // Admins can always create forms
        if ($this->isAdmin()) {
            return true;
        }
        
        // Check if user has explicit permission
        return $this->can_create_forms ?? false;
    }

    public function canCreateUsers()
    {
        // Admins can always create users
        if ($this->isAdmin()) {
            return true;
        }
        
        // Check if user has explicit permission
        return $this->can_create_users ?? false;
    }
}
