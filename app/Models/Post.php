<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Trait\HasCustomFields;

class Post extends Model
{
    use HasFactory, HasUuids, SoftDeletes, HasCustomFields;

    protected $table = 'posts';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'uuid',
        'post_id',
        'google_post_id',
        'name',
        'account_id',
        'location_id',
        'place_id',
        'institute_id',
        'centre_title',
        'language_code',
        'summary',
        'topic_type',
        'state',
        'search_url',
        'call_to_action',
        'cta_action_type',
        'cta_url',
        'event',
        'offer',
        'media',
        'featured_image',
        'create_time',
        'update_time',
        'raw',
        'source',
        'is_featured',
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'call_to_action' => 'array',
        'event'          => 'array',
        'offer'          => 'array',
        'media'          => 'array',
        'raw'            => 'array',
        'is_featured'    => 'boolean',
        'create_time'    => 'datetime',
        'update_time'    => 'datetime',
    ];

    protected $appends = [
        'image_url',
        'cta_button_text',
        'cta_button_url',
        'is_google_synced',
        'is_group',
        'places_count',
        'places_details',
        'target_places',
    ];

    /**
     * Specify the UUID column name.
     */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    /**
     * Relationship: Linked Institute via place_id
     */
    public function institute()
    {
        return $this->belongsTo(Institute::class, 'place_id', 'place_id');
    }

    /**
     * Relationship: Linked Institute via institute_id foreign key
     */
    public function instituteById()
    {
        return $this->belongsTo(Institute::class, 'institute_id', 'id');
    }

    /**
     * Accessor for primary image URL (featured_image or first item from media array).
     */
    public function getImageUrlAttribute()
    {
        if (!empty($this->featured_image)) {
            return $this->featured_image;
        }

        if (!empty($this->media) && is_array($this->media) && count($this->media) > 0) {
            return $this->media[0]['google_url'] ?? null;
        }

        return null;
    }

    /**
     * Accessor for human-readable Call To Action button label.
     */
    public function getCtaButtonTextAttribute()
    {
        $action = $this->cta_action_type ?? ($this->call_to_action['actionType'] ?? null);
        if (!$action) {
            return null;
        }

        $labels = [
            'BOOK'        => 'Book Now',
            'ORDER'       => 'Order Online',
            'SHOP'        => 'Shop Now',
            'LEARN_MORE'  => 'Learn More',
            'SIGN_UP'     => 'Sign Up',
            'CALL'        => 'Call Now',
        ];

        return $labels[$action] ?? ucwords(strtolower(str_replace('_', ' ', $action)));
    }

    /**
     * Accessor for Call To Action URL.
     */
    public function getCtaButtonUrlAttribute()
    {
        return $this->cta_url ?: ($this->call_to_action['url'] ?? $this->search_url);
    }

    /**
     * Accessor for search_url: ensures search_url is NEVER null.
     * Falls back to a valid Google Maps / Search URL if not already stored.
     */
    public function getSearchUrlAttribute($value)
    {
        if (!empty($value)) {
            return $value;
        }

        $query = $this->centre_title ?: 'ICA Edu Skills';
        if (!empty($this->place_id)) {
            return "https://www.google.com/maps/search/?api=1&query=" . urlencode($query) . "&query_place_id=" . urlencode($this->place_id);
        }

        return "https://www.google.com/maps/search/?api=1&query=" . urlencode($query);
    }

    /**
     * Accessor to check if post is confirmed published/synced to Google Business Profile.
     */
    public function getIsGoogleSyncedAttribute()
    {
        $raw = is_array($this->raw) ? $this->raw : json_decode($this->raw ?? '[]', true);
        if (!empty($raw['name']) || (!empty($this->name) && str_contains($this->name, 'localPosts'))) {
            return true;
        }

        $rawSearchUrl = $this->attributes['search_url'] ?? null;
        if (!empty($rawSearchUrl) && str_contains($rawSearchUrl, 'search.google.com/local/posts')) {
            return true;
        }

        return false;
    }

    /**
     * Accessor to check if post is a grouped draft targeting multiple business places.
     */
    public function getIsGroupAttribute()
    {
        $raw = is_array($this->raw) ? $this->raw : json_decode($this->raw ?? '[]', true);
        if (!empty($raw['is_group'])) {
            return true;
        }
        if (!empty($raw['places_count']) && $raw['places_count'] > 1) {
            return true;
        }
        if (!empty($raw['target_places']) && is_array($raw['target_places']) && count($raw['target_places']) > 1) {
            return true;
        }
        return false;
    }

    /**
     * Accessor for count of business places targeted by this post.
     */
    public function getPlacesCountAttribute()
    {
        $raw = is_array($this->raw) ? $this->raw : json_decode($this->raw ?? '[]', true);
        if (!empty($raw['places_count'])) {
            return (int)$raw['places_count'];
        }
        if (!empty($raw['target_places']) && is_array($raw['target_places'])) {
            return count($raw['target_places']);
        }
        return 1;
    }

    /**
     * Accessor for target places identifiers array.
     */
    public function getTargetPlacesAttribute()
    {
        $raw = is_array($this->raw) ? $this->raw : json_decode($this->raw ?? '[]', true);
        return $raw['target_places'] ?? [];
    }

    /**
     * Accessor for detailed array of target business places.
     */
    public function getPlacesDetailsAttribute()
    {
        $raw = is_array($this->raw) ? $this->raw : json_decode($this->raw ?? '[]', true);
        return $raw['places_details'] ?? [];
    }

    /**
     * Scope: Only active posts
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Scope: Only live posts
     */
    public function scopeLive($query)
    {
        return $query->where('state', 'LIVE');
    }

    /**
     * Scope: Only featured posts
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', 1);
    }

    /**
     * Scope: Filter by place_id
     */
    public function scopeForPlace($query, $placeId)
    {
        return $query->where('place_id', $placeId);
    }

    /**
     * Scope: Filter by topic type (STANDARD, EVENT, OFFER, ALERT)
     */
    public function scopeTopicType($query, $type)
    {
        return $query->where('topic_type', strtoupper($type));
    }
}
