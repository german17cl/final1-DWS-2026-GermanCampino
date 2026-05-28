<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = [
        'name',
        'country',
        'sport',
        'category',

    ];

    //N:M
    public function championships(){
        return $this->belongsToMany(Championship::class);
    }
}
