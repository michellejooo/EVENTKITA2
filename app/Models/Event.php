<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'proposal_id',
        'organizer_id',
        'category_id',
        'venue_id',
        'title',
        'slug',
        'description',
        'poster',
        'event_date',
        'start_time',
        'end_time',
        'registration_deadline',
        'quota',
        'registration_count',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'registration_deadline' => 'datetime',
        ];
    }

    public function proposal()
    {
        return $this->belongsTo(Proposal::class);
    }

    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function documentations()
    {
        return $this->hasMany(Documentation::class);
    }

    public function activityReport()
    {
        return $this->hasOne(ActivityReport::class);
    }
}