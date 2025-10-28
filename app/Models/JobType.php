<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobType extends Model
{
    use HasFactory;

    // Table name (optional, inferred automatically)
    protected $table = 'job_types';

    // Fillable fields for mass assignment
    protected $fillable = [
        'name',
    ];

    /**
     * Relationship: A JobType can be linked to many Students
     * (if 'job_type_id' exists in the students table)
     */

    public function companyJobs()
    {
        return $this->hasMany(CompanyJob::class, 'job_type_id');
    }

    // public function students()
    // {
    //     return $this->hasMany(Student::class);
    // }
}
