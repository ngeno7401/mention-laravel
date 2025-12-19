<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'admission_number',
        'first_name',
        'last_name',
        'date_of_birth',
        'gender',
        'parent_name',
        'parent_phone',
        'address',
        'photo',
        'stream_id',
    ];

    public function stream()
    {
        return $this->belongsTo(Stream::class, 'stream_id');
    }

    // Access the school class via the stream
    public function schoolClass()
    {
        return $this->hasOneThrough(
            \App\Models\SchoolClass::class, // final model
            \App\Models\Stream::class,      // intermediate model
            'id',                            // local key on Stream? 
            'id',                            // local key on SchoolClass
            'stream_id',                     // foreign key on Student table
            'class_id'                       // foreign key on Stream table
        );
    }

    // Optional: class average
    public function classAverage()
    {
        return $this->grades()->avg('score');
    }

    // Optional: subjects enrolled
    public function subjects()
    {
        return $this->hasManyThrough(
            \App\Models\Subject::class,
            \App\Models\Grade::class,
            'student_id', // FK on grades table
            'id',         // FK on subjects table
            'id',         // local key on student
            'subject_id'  // local key on grades table
        );
    }

    // Grades
    public function grades()
    {
        return $this->hasMany(\App\Models\Grade::class);
    }

    // Full name accessor
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    // Class name accessor
    public function getClassNameAttribute()
    {
        return $this->stream?->schoolClass?->name;
    }

    // Stream name accessor
    public function getStreamNameAttribute()
    {
        return $this->stream?->name;
    }
}
