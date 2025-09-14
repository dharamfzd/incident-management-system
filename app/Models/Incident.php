<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Incident extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'organization_type',
        'incident_id',
        'reporter_name',
        'reporter_email',
        'reporter_phone',
        'reported_at',
        'priority',
        'status'
    ];

    public static function generateIncidentId()
    {
        do {
            $id = 'RMG' . rand(10000, 99999) . date('Y');
        } while (self::where('incident_id', $id)->exists());

        return $id;
    }


    /**
     * Get the user that owns the incident.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
