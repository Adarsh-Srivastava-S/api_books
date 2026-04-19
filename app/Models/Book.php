<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'cover_image',
        'price',
        'published_date',
        '_deleted',
    ];

    protected $casts = [
        'price'          => 'decimal:2',
        'published_date' => 'date',
        '_deleted'       => 'boolean',
    ];

    protected $hidden = ['_deleted'];

    /**
     * Scope: only non-deleted books
     */
    public function scopeActive($query)
    {
        return $query->where('_deleted', 0);
    }

    /**
     * Soft delete: set _deleted = 1
     */
    public function softDelete()
    {
        $this->_deleted = 1;
        $this->save();
    }

    /**
     * Append cover image full URL
     */
    protected $appends = ['cover_image_url'];

    public function getCoverImageUrlAttribute()
    {
        if ($this->cover_image) {
            return asset('storage/' . $this->cover_image);
        }
        return null;
    }
}
