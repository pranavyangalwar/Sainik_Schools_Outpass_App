<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cadet extends Model
{
    protected $fillable = ['rollno', 'name', 'class', 'house', 'status'];
    protected $table = 'cadets';

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
    public function responses()
    {
        return $this->hasMany(Response::class, 'rollno');
    }
}
