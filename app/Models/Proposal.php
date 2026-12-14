<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proposal extends Model
{
    protected $fillable = [
        'organizer_id',
        'organizer_name',
        'organizer_contact',
        'event_title',
        'category_id',
        'description',
        'proposal_summary',
        'proposal_doc_url',
        'event_date',
        'start_time',
        'end_time',
        'estimated_participants',
        'estimated_budget',
        'venue_id',
        'status',
        'admin_notes',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'reviewed_at' => 'datetime',
        ];
    }

    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    public function event()
    {
        return $this->hasOne(Event::class);
    }
}