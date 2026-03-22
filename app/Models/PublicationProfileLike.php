<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublicationProfileLike extends Model
{
    protected $fillable = ['profile_id', 'publication_id'];
    
}
