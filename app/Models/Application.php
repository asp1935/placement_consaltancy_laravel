<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    //

    use HasFactory;
    protected $table = 'applications';

    protected $fillable = [
        'student_id',
        'job_id',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
    public function companyJob()
    {
        return $this->belongsTo(CompanyJob::class, 'job_id');
    }

}
