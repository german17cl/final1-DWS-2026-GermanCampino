<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Championship extends Model
{
    protected $fillable = [
        'name',
        'sport',
        'city',
        'start_date',
        'end_date',
    ];

    //N:M

    public function teams(){
        return $this->belongsToMany(Team::class)
            ->withPivot('points')
            ->withTimestamps();
    }
}
