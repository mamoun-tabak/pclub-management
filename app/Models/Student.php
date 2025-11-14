<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'university_id', 'email', 'college', 'level', 'phone', 'committee_id'];

    protected $guarded = [];

    function committee()
    {
        return $this->belongsTo(Committee::class);
    }
}
