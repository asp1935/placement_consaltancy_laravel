<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobCategory extends Model
{
    use HasFactory;

    // Table name (optional, Laravel infers this automatically)
    protected $table = 'job_categories';

    // Fillable fields for mass assignment
    protected $fillable = [
        'name',
    ];

    /**
     * Relationship: A JobCategory has many SubJobCategories
     */
    public function subJobCategories()
    {
        return $this->hasMany(SubJobCategory::class);
    }

    public function companyJobs()
    {
        return $this->hasMany(CompanyJob::class, 'job_category_id');
    }

}
