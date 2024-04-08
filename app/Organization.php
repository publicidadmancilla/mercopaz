<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    //

    public function category($value='')
    {
    	return $this->belongsTo(Category::class);
    }

    public function tags()
    {
    	return $this->belongsToMany(Tag::class);
    }
}
