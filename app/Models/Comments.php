<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comments extends Model
{
    protected $fillable = [
        "short_author","full_author","rank","comment","duty",
    ];
}
