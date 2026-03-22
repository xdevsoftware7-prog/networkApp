<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commentaire extends Model
{
    protected $fillable = ['contenu', 'profile_id', 'publication_id'];

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }
}
