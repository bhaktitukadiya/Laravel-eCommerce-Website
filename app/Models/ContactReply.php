<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactReply extends Model
{
    use HasFactory;

    protected $fillable = [
        'contact_message_id',
        'user_id',
        'sender_type',
        'sender_name',
        'sender_email',
        'message',
        'attachment',
    ];

    /**
     * Get the contact message thread.
     */
    public function contactMessage(): BelongsTo
    {
        return $this->belongsTo(ContactMessage::class);
    }

    /**
     * Get the user who sent this reply if any.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if reply is from admin.
     */
    public function isAdmin(): bool
    {
        return $this->sender_type === 'admin';
    }

    /**
     * Check if reply is from customer.
     */
    public function isCustomer(): bool
    {
        return $this->sender_type === 'customer';
    }
}
