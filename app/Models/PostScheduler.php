<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\LogsActivity;
use App\Traits\HasCustomFields;
use Carbon\Carbon;

class PostScheduler extends Model
{
    use HasFactory, HasUuids, SoftDeletes, LogsActivity, HasCustomFields;

    protected $table = 'post_schedulers';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'uuid',
        'type',
        'category',
        'topic',
        'url',
        'image_type',
        'image_count',
        'primary_keyword',
        'secondary_keyword',
        'final_prompt',
        'instruction',
        'audience',
        'hashtags',
        'pain_points',
        'competitor_url',
        'settings',
        'schedule_date',
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'schedule_date' => 'datetime',
        'settings'      => 'array',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    /**
     * Scope: Pending posts
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope: Scheduled posts
     */
    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    /**
     * Scope: Published posts
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope: Failed posts
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Scope: Posts that are scheduled and due for execution
     */
    public function scopeDue($query)
    {
        return $query->where('status', 'scheduled')
                     ->where('schedule_date', '<=', Carbon::now());
    }

    /**
     * Scope: Filter by type
     */
    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope: Filter by category
     */
    public function scopeCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Check if schedule is currently due
     */
    public function isDue(): bool
    {
        if ($this->status !== 'scheduled' || empty($this->schedule_date)) {
            return false;
        }

        return Carbon::parse($this->schedule_date)->isPast();
    }

    /**
     * Mark schedule as published
     */
    public function markAsPublished(): bool
    {
        return $this->update([
            'status' => 'published',
        ]);
    }

    /**
     * Mark schedule as failed
     */
    public function markAsFailed(?string $reason = null): bool
    {
        $data = ['status' => 'failed'];
        if ($reason) {
            $settings = $this->settings ?? [];
            $settings['failure_reason'] = $reason;
            $data['settings'] = $settings;
        }

        return $this->update($data);
    }
}
