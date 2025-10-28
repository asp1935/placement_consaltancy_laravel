<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasFactory;

    // Table name (optional, Laravel infers this)
    protected $table = 'educations';

    // Fillable fields
    protected $fillable = [
        'degree',
    ];

    /**
     * Relationship: Education has many Students
     */
    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
