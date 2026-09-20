<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContactMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'status',
        'is_read',
        'last_replied_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'last_replied_at' => 'datetime',
    ];

    /**
     * Self-healing database schema initialization.
     */
    public static function ensureTablesExist(): void
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('contact_messages')) {
                \Illuminate\Support\Facades\Schema::create('contact_messages', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->id();
                    $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                    $table->string('name');
                    $table->string('email');
                    $table->string('phone')->nullable();
                    $table->string('subject');
                    $table->text('message');
                    $table->string('status')->default('new');
                    $table->boolean('is_read')->default(false);
                    $table->timestamp('last_replied_at')->nullable();
                    $table->timestamps();
                });
            }

            if (!\Illuminate\Support\Facades\Schema::hasTable('contact_replies')) {
                \Illuminate\Support\Facades\Schema::create('contact_replies', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->id();
                    $table->foreignId('contact_message_id')->constrained('contact_messages')->cascadeOnDelete();
                    $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                    $table->string('sender_type')->default('customer');
                    $table->string('sender_name');
                    $table->string('sender_email');
                    $table->text('message');
                    $table->string('attachment')->nullable();
                    $table->timestamps();
                });
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Contact schema self-heal: ' . $e->getMessage());
        }
    }

    /**
     * Get the associated registered customer if any.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all conversation replies/messages in this thread.
     */
    public function replies(): HasMany
    {
        return $this->hasMany(ContactReply::class)->orderBy('created_at', 'asc');
    }

    /**
     * Scope to filter unread messages.
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Get badge class for message status.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'new' => 'bg-danger',
            'in_progress' => 'bg-warning text-dark',
            'replied' => 'bg-info text-dark',
            'closed' => 'bg-success',
            default => 'bg-secondary',
        };
    }

    /**
     * Get human readable status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'new' => 'New Inquiry',
            'in_progress' => 'In Progress',
            'replied' => 'Replied',
            'closed' => 'Resolved / Closed',
            default => ucfirst($this->status),
        };
    }
}
