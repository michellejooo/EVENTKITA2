<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'status',
    ];

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function proposals()
    {
        return $this->hasMany(Proposal::class);
    }
}