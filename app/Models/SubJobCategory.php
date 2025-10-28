<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubJobCategory extends Model
{
    use HasFactory;

    // Table name (optional, Laravel infers this automatically)
    protected $table = 'sub_job_categories';

    // Fillable fields for mass assignment
    protected $fillable = [
        'job_category_id',
        'name',
    ];

    /**
     * Relationship: SubJobCategory belongs to a JobCategory
     */
    public function jobCategory()
    {
        return $this->belongsTo(JobCategory::class);
    }

     public function companyJobs()
    {
        return $this->hasMany(CompanyJob::class, 'sub_job_category_id');
    }
}
