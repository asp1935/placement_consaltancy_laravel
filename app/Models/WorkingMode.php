<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkingMode extends Model
{
    use HasFactory;

    // Table name (optional, inferred automatically)
    protected $table = 'working_modes';

    // Fillable fields
    protected $fillable = [
        'name',
    ];

    /**
     * Relationship: A WorkingMode can be linked to many Students
     * (if you have a working_mode_id in students table)
     */

    public function companyJobs()
    {
        return $this->hasMany(CompanyJob::class, 'working_mode_id');
    }

    // public function students()
    // {
    //     return $this->hasMany(Student::class);
    // }
}
