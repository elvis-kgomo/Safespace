<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'abuse_type_id',
        'subtype_id',
        'description',
        'image_path',
        'is_anonymous',
        'case_number',
        'reporter_email',
        'phone_number',
        'full_name',
        'age',
        'location',
        'school_name',
    ];

    /**
     * Get the abuse type associated with the report.
     */
    public function abuseType(): BelongsTo
    {
        return $this->belongsTo(AbuseType::class);
    }

    /**
     * Get the subtype associated with the report.
     */
    public function subtype(): BelongsTo
    {
        return $this->belongsTo(Subtype::class);
    }

    /**
     * Get the user who submitted the report.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
