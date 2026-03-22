<?php

namespace App\Models;

use Illuminate\Auth\Authenticatable as AuthAuthenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;

class Profile extends Model implements Authenticatable, MustVerifyEmail, CanResetPasswordContract
{
    use AuthAuthenticatable, SoftDeletes, MustVerifyEmailTrait, Notifiable,CanResetPassword;
    protected $fillable = ['name', 'email', 'password', 'bio', 'image', 'role', 'email_verified_at'];
    public function publications()
    {
        return $this->hasMany(Publication::class);
    }

    // les publication aimé par ce profile
    public function likedPublications()
    {
        return $this->belongsToMany(
            Publication::class,
            'publication_profile_like',
            'profile_id',
            'publication_id'
        )->withPivot('reaction_type')
            ->withTimestamps();
    }
}
