<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notice extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'title', 'body',
        'attachment', 'status', 'published_at',
    ];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    /** A notice belongs to one user (the admin who wrote it). */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** A notice belongs to one category. */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** Only notices that students are allowed to see. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where(function (Builder $q) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function isImage(): bool
    {
        return $this->attachment
            && in_array(strtolower(pathinfo($this->attachment, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png'], true);
    }

    public function attachmentUrl(): ?string
    {
        return $this->attachment ? asset('uploads/notices/'.$this->attachment) : null;
    }
}
