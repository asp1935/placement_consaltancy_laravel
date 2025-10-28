<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyJob extends Model
{
    use HasFactory;

    protected $table = 'company_jobs';

    protected $fillable = [
        'job_title',
        'company_name',
        'description',
        'openings',
        'min_exp',
        'max_exp',
        'is_active',
        'education_id',
        'working_mode_id',
        'job_type_id',
        'job_category_id',
        'sub_job_category_id',
        'location',
        'education_ids',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];




      //  Accessors & Mutators for comma-separated education IDs
    public function setEducationIdsAttribute($value)
    {
        $this->attributes['education_ids'] = is_array($value)
            ? implode(',', $value)
            : $value;
    }

    public function getEducationIdsAttribute($value)
    {
        return $value ? explode(',', $value) : [];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */



    public function workingMode()
    {
        return $this->belongsTo(WorkingMode::class, 'working_mode_id');
    }

    // Job type (full-time, part-time, contract)
    public function jobType()
    {
        return $this->belongsTo(JobType::class, 'job_type_id');
    }

    // Main category
    public function jobCategory()
    {
        return $this->belongsTo(JobCategory::class, 'job_category_id');
    }

    // Sub category
    public function subJobCategory()
    {
        return $this->belongsTo(SubJobCategory::class, 'sub_job_category_id');
    }

    //applications
    public function applications()
    {
        return $this->hasMany(Application::class, 'job_id');
    }


    
    /*
    |--------------------------------------------------------------------------
    | Virtual Relationship: Education
    |--------------------------------------------------------------------------
    |
    | This allows you to use $job->education just like a real relationship,
    | even though we're storing comma-separated IDs in `education_ids`.
    |
    */

    public function getEducationAttribute()
    {
        $ids = $this->education_ids; // Already array because of accessor
        return Education::whereIn('id', $ids)->get();
    }
}
