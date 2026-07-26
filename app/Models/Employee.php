<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'kpi_score'
    ];

    public function assignments()
    {
        return $this->hasMany(CustomerAssignment::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}