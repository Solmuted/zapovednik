<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VeteranPhoto extends Model
{
    protected $fillable = ['veteran_id', 'image', 'caption', 'sort'];
}
