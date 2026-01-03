<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'requester_type',
        'requester_id',
        'status',
        'message',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function course() {
        return $this->belongsTo(Course::class);
    }

    // Polymorphic requester (Student or Lecturer)
    public function requester()
    {
        return $this->morphTo(null, 'requester_type', 'requester_id');
    }
}
