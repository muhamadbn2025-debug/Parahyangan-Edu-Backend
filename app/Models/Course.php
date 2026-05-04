<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Course extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'price'
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_courses');
    }
}