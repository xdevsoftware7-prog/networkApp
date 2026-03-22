<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Publication extends Model
{
    use SoftDeletes;
    protected $dates = ['created_at'];
    protected $fillable = ['titre', 'body', 'image', 'profile_id'];
    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    // les profiles ayant aimé cette publication
    public function likers()
    {
        return $this->belongsToMany(Profile::class, 'publication_profile_like')
            ->withPivot('reaction_type') // <--- INDISPENSABLE
            ->withTimestamps();
    }
    public function commentaires()
    {
        return $this->hasMany(Commentaire::class)->latest(); // Les plus récents en premier
    }
}
