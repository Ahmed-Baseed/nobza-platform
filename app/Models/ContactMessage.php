<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'name',
        'phone',
        'whatsapp',
        'email',
        'subject',
        'message',
        'status',
        'ip_address',
        'read_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'read_at'    => 'datetime',
    ];

    /* ---- Scopes ---- */

    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    /* ---- Helpers ---- */

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }

    public function markAsRead(): void
    {
        $this->update(['status' => 'read', 'read_at' => now()]);
    }

    public function markAsReplied(): void
    {
        $this->update(['status' => 'replied', 'read_at' => $this->read_at ?? now()]);
    }

    public function markAsNew(): void
    {
        $this->update(['status' => 'new', 'read_at' => null]);
    }
}
