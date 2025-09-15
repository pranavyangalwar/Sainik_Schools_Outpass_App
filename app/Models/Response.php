<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Response extends Model
{
    protected $fillable = ['rollno', 'class', 'house', 'date', 'accompanied_by', 'status'];

    public function cadet()
    {
        return $this->belongsTo(Cadet::class, 'rollno');
    }
    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }
}
