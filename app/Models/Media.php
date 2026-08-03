<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    /**
     * Mass assignable fields.
     */
    protected $fillable = [
        'filename',
        'path',
        'mime_type',
        'size',
    ];

    /**
     * Human-readable file size.
     */
    public function getReadableSizeAttribute(): string
    {
        $bytes = $this->size;

        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        }

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }

        return $bytes . ' Bytes';
    }

    /**
     * Full URL to the uploaded image.
     */
    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }

    /**
     * Original filename without extension.
     */
    public function getNameAttribute(): string
    {
        return pathinfo($this->filename, PATHINFO_FILENAME);
    }
}