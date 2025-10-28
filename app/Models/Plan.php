<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    //

    use HasFactory;

    protected $table = 'plans';

    protected $fillable = [
        'name',
        'price',
        'duration_days',
        'features',
        'is_active',
    ];

    // Relationships
    
    public function studentPlans()
    {
        return $this->hasMany(StudentPlan::class);
    }

    public function planHistories()
    {
        return $this->hasMany(PlanHistory::class);
    }
    public function activeStudentPlans()
    {
        return $this->hasMany(StudentPlan::class)->where('status', 'active');
    }
    

}

