<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    use HasFactory;

    protected $fillable = [
        'abuse_type_id',
        'subtype_id',
        'description',
        'reporter_email',
        'phone_number',
        'image_path',
        'full_name',
        'location',
        'school_name',
        'case_number', // Make sure this is in your fillable array
    ];
}
