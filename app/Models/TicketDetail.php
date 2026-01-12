<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TicketDetail extends Model
{
    /** @use HasFactory<\Database\Factories\TicketDetailFactory> */
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'technical_summary',
        'metadata_json',
        'enriched_at',
    ];

    protected $casts = [
        'metadata_json' => 'array',
        'enriched_at' => 'datetime',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }
}
