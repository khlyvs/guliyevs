<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Projects extends Model
{

    protected $fillable = ['category_id', 'title', 'text', 'url', 'img'];

    public function category()
    {
        return $this->belongsTo(Categories::class);
    }

    

}

