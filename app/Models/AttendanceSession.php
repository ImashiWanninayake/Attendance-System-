<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Course;

class AttendanceSession extends Model
{
    protected $table = 'attendance_sessions';

    protected $fillable = [
        'course_id', 'lecturer_id', 'name', 'token', 'expires_at'
    ];

    protected $dates = ['expires_at', 'created_at', 'updated_at'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
