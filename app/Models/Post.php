<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(["title", "body", "user_id"])]
class Post extends Model
{
    public function user() 
    {
        return $this->belongsTo(User::class);
    }
}
