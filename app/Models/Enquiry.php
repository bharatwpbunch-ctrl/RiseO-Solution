<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'service_requested',
        'budget_range',
        'message',
        'status',
        'admin_notes',
        'ip_address',
        'user_agent',
    ];

    /**
     * Scope new unread enquiries.
     */
    public function scopeNew(Builder $query): Builder
    {
        return $query->where('status', 'new')->orderBy('created_at', 'desc');
    }
}

