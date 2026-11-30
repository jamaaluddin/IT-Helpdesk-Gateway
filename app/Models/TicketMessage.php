<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketMessage extends Model
{
    protected $table = 'ticket_messages';

    protected $fillable = [
        'ticket_id',
        'user_id',
        'message',
    ];

    /**
     * Relasi pesan dengan tiket.
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    /**
     * Relasi pesan dengan pengguna pengirim.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
