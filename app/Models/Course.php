<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'code','title','description','lecturer_id'
    ];

    public function lecturer()
    {
        return $this->belongsTo(Lecturer::class);
    }

    public function students()
    {
        // pivot table course_student connects students.id
        return $this->belongsToMany(Student::class, 'course_student', 'course_id', 'student_id')->withTimestamps();
    }

    public function notes()
    {
        return $this->hasMany(LectureNote::class);
    }

    public function requests()
    {
        return $this->hasMany(CourseRequest::class);
    }
}
