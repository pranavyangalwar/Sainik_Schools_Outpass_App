<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = ['date', 'type', 'status'];
    protected $table = 'schedules';

    public function cadets()
    {
        return $this->belongsToMany(Cadet::class);
    }
    public function responses()
    {
        return $this->hasMany(Response::class);
    }
    // protected $casts = [
    //     'date' => 'datetime:d-M-Y',
    // ];
}
