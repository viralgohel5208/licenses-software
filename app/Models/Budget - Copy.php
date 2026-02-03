<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Budget extends Model {
    use HasFactory;

    protected $table = 'budget';
    protected $fillable = [
        'commercialID', 'user_type', 'company', 'commercialName', 'concept', 'subTotal', 'vat', 'total', 'condition', 'status', 'created_by', 'licensedConcept', 'licensedEnvironment'
    ];
}
