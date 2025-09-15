<?php

namespace App\Models;

use App\Casts\ImageToURLCast;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = [
        'name',
        'father_name',
        'grand_fa_name',
        'department',
        'original_address',
        'current_address',
        'dob',
        'blood_group',
        'national_id',
        'nationality',
        'militery_status',
        'image',
        'job_title',
        'position',
        'salary',
        'shift',
        'contract_type',
        'job_start_date',
        'edu_description',
        'edu_level',
        'edu_field_of_study',
        'edu_start_date',
        'edu_end_date',
        'facebook',
        'whatsapp',
        'youtube',
        'email',
        'mobile',
        'twitter',
        'attachments',
        'created_user_id'
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'attachments' => 'array',  // Cast 'attachments' to an array
            'dob' => 'datetime:Y-m-d',
            'job_start_date' => 'datetime:Y-m-d',
            'edu_start_date' => 'datetime:Y-m-d',
            'edu_end_date' => 'datetime:Y-m-d',
            'image' => ImageToURLCast::class
        ];
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(EmployeeAttendance::class,'employee_id');
    }

    public function dedicated_items(): HasMany
    {
        return $this->hasMany(ItemDedication::class,'employee_id')->with('item')->with('user');
    }
}
