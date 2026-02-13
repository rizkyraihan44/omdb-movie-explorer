<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    protected $fillable = [
        'imdb_id',
        'title',
        'year',
        'poster'
    ];
}
