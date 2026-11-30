<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketHandlingHistory extends Model
{
    protected $table = 'ticket_handling_histories';

    protected $fillable = [
        'ticket_id',
        'previous_method',
        'new_method',
        'previous_status',
        'new_status',
        'resume_status',
        'changed_by',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
