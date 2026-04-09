<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Veteran extends Model
{
    protected $fillable = ['name', 'biography', 'image', 'published_at'];

    protected $casts = [
     'published_at' => 'datetime',
    ];

    public function photos()
    {
        return $this->hasMany(VeteranPhoto::class)->orderBy('sort');
    }
}
