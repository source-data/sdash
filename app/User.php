<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Schema;
use App\Notifications\ResetPassword as ResetPasswordNotification;
use Illuminate\Support\Str;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    /**
     * The roles that a user can have on a panel
     */
    const PANEL_ROLE_AUTHOR = 'author';
    const PANEL_ROLE_CURATOR = 'curator';
    const PANEL_ROLE_CORRESPONDING_AUTHOR = 'corresponding';

    /**
     * General user roles
     */
    const USER_ROLE_ADMIN = 'admin';
    const USER_ROLE_SUPERADMIN = 'superadmin';
    const USER_ROLE_USER = 'user';

    const ORCID_REGEX = '/0000-000(1-[5-9]|2-[0-9]|3-[0-4])\d{3}-\d{3}[\dX]/';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'firstname',
        'surname',
        'email',
        'password',
        'role',
        'avatar',
        'institution_name',
        'institution_address',
        'department_name',
        'linkedin',
        'twitter',
        'orcid',
        'has_consented',
    ];

    /**
     * Set user_slug to a random UUID on creation
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();

        // auto-sets values on creation
        static::creating(function ($query) {
            $query->user_slug = Str::uuid();
        });
    }

    public function is_superadmin()
    {
        return $this->role === 'superadmin';
    }

    public function is_admin()
    {
        return $this->role === 'admin';
    }

    /**
     * The panels that were uploaded by this user
     */
    public function panels()
    {
        return $this->hasMany('App\Models\Panel');
    }

    /**
     * All panels where this user has an authorial role - whether author, curator or corresponding author
     */
    public function authoredPanels()
    {
        return $this->belongsToMany('App\Models\Panel')->withPivot('role')->as('role');
    }

    public function groups()
    {
        return $this->belongsToMany('App\Models\Group');
    }

    public function confirmedGroups()
    {
        return $this->belongsToMany('App\Models\Group')->wherePivot('status', 'confirmed');
    }

    public function pendingGroups()
    {
        return $this->belongsToMany('App\Models\Group')->wherePivot('status', 'pending');
    }

    public function panelLogRecords()
    {
        return $this->hasMany('App\Models\PanelLog');
    }

    public function consents()
    {
        return $this->hasMany('App\Models\UserConsent');
    }

    /**
     * Send the password reset notification, taking into account that the URL will be a path that is rendered by Vue JS, not by Laravel
     *
     * @param string $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token', 'created_at', 'updated_at'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
