<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable; // Extend for auth
use Illuminate\Notifications\Notifiable;

class Student extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'students';

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'gender',
        'dob',
        'address',
        'city',
        'state',
        'country',
        'education_id',
        'job_category_id',
        'experience_years',
        'skills',
        // 'resume',
        'status',
    ];

    /**
     * Hidden fields for arrays / JSON
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute casting
     */
    protected $casts = [
        'dob' => 'date',
        'experience_years' => 'integer',
    ];

    /**
     * Relationships
     */

    // Education (Many students belong to one education)
    public function education()
    {
        return $this->belongsTo(Education::class, 'education_id');
    }

    // Job category
    public function jobCategory()
    {
        return $this->belongsTo(JobCategory::class, 'job_category_id');
    }

    // Student Plans
    public function studentPlans()
    {
        return $this->hasMany(StudentPlan::class, 'student_id', 'id');
    }

    //Histories of Plans
    public function planHistories()
    {
        return $this->hasMany(PlanHistory::class, 'student_id', 'id');
    }

    //applications
    public function applications()
    {
        return $this->hasMany(Application::class, 'student_id');
    }

    public function currentPlan()
    {
        return $this->hasOne(StudentPlan::class)->where('status', 'active')->latest('start_date');
    }

    /**
     * Mutators & Accessors
     */

    // // Hash password automatically
    // public function setPasswordAttribute($value)
    // {
    //     if ($value) {
    //         $this->attributes['password'] = bcrypt($value);
    //     }
    // }

    // Convert skills string to array (comma-separated)
    public function getSkillsAttribute($value)
    {
        return $value ? explode(',', $value) : [];
    }

    public function setSkillsAttribute($value)
    {
        $this->attributes['skills'] = is_array($value) ? implode(',', $value) : $value;
    }
}
