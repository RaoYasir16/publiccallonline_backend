<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class ChatMessageAttachment extends Model
{
    use HasFactory;
    use LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'chat_message_id',
        'file_path',
        'file_type'
    ];

    /**
     * Relation with ChatMessage
     * @return BelongsTo
     */
    public function message(): BelongsTo
    {
        return $this->belongsTo(ChatMessage::class);
    }

    // Get full file URL
    public function getFileUrlAttribute()
    {
        return Storage::url($this->file_path);
    }


    /**
     * Set up the activity logging
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty();
    }
}
