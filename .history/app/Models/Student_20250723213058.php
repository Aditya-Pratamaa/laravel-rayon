<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    //
    protected $table = 'students';
    protected $fillable = ['nis', 'name', 'image', 'gender', 'role', 'grade_id', 'department_id'];

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * News yang melibatkan student ini.
     */
    public function news()
    {
        return $this->belongsToMany(News::class, 'news_student', 'student_id', 'news_id');
    }
}
