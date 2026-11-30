<?php

namespace App\Models;

use App\Models\User;
use App\Models\Office;
use App\Models\Department;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    protected $table = 'tickets';

    protected $fillable = [
        'ticket_number',
        'queue_number',
        'queue_date',
        'user_id',
        'office_id',
        'department_id',
        'category_id',
        'asset_id',
        'subject',
        'description',
        'problem_image',
        'resolution_notes',
        'reopen_reason',
        'evidence',
        'priority',
        'handling_method',
        'remote_application',
        'remote_address',
        'remote_password',
        'status',
        'assigned_to',
        'assigned_at',
        'resolved_at',
        'closed_at',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(TicketCategory::class, 'category_id');
    }


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class, 'office_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    public function handlingHistories(): HasMany
    {
        return $this->hasMany(
            TicketHandlingHistory::class,
            'ticket_id'
        )->latest();
    }

    protected function casts(): array
    {
        return [
            'remote_password' => 'encrypted',
        ];
    }

}
