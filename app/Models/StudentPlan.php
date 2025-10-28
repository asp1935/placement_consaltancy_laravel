<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'plan_id',
        'start_date',
        'end_date',
        'status',
    ];

    // Relationships
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }



    public function histories()
    {
        return $this->hasMany(PlanHistory::class, 'student_id', 'student_id')
                    ->where('plan_id', $this->plan_id);
    }
}
