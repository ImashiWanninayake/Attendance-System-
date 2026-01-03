<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lecturer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'lecturer_id',
        'full_name',
        'department',
        'phone',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function courses()
{
    return $this->hasMany(\App\Models\Course::class, 'lecturer_id');
}

public function notes()
{
    return $this->hasMany(\App\Models\LectureNote::class, 'lecturer_id');
}

public function requests()
{
    return $this->morphMany(\App\Models\CourseRequest::class, 'requester', 'requester_type', 'requester_id');
}

}
