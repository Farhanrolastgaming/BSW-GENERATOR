<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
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
        ];
    }

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new \App\Notifications\ResetPasswordNotification($token));
    }

    /**
     * Get WordPress sites owned by this user.
     */
    public function wordpressSites(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(WordpressSite::class);
    }

    /**
     * Get Blogger / Blogspot sites owned by this user.
     */
    public function bloggerSites(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(BloggerSite::class);
    }

    /**
     * Get articles created by this user.
     */
    public function articles(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Article::class);
    }

    /**
     * Get the activation code associated with this user.
     */
    public function activationCode(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(ActivationCode::class);
    }

    /**
     * Check if user has active internal activation (Admin bypasses this).
     */
    public function hasActiveActivation(): bool
    {
        if ($this->hasRole('admin')) {
            return true;
        }

        return $this->activationCode()
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
            })
            ->exists();
    }
}
