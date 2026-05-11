<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\AddressFormatterTrait;

class EmployeeAddress extends Model
{
    use HasFactory, SoftDeletes, AddressFormatterTrait;

    protected $fillable = [
        'employee_id',
        'address_line',
        'city',
        'state',
        'zip_code',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
