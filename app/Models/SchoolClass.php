<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



    class SchoolClass extends Model
{
    protected $fillable = ['name'];

    public function streams()
    {
        return $this->hasMany(Stream::class, 'class_id');
    }
}


