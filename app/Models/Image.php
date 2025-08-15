<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'filename',
        'original_name',
        'file_path',
        'file_size',
        'mime_type',
        'extension',
        'storage_type',
    ];

    /**
     * Get the user that owns the image.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the full URL for the image.
     */
    public function getUrlAttribute(): string
    {
        if (empty($this->file_path)) {
            return '';
        }

        // Handle S3 storage
        if ($this->storage_type === 's3') {
            return config('filesystems.disks.s3.url') . '/' . $this->file_path;
        }

        // Handle local storage
        return url('storage/' . $this->file_path);
    }

    /**
     * Get the formatted file size.
     */
    public function getFormattedSizeAttribute(): string
    {
        $bytes = (int) $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Check if image is stored locally
     */
    public function isLocal(): bool
    {
        return $this->storage_type === 'local';
    }

    /**
     * Check if image is stored on S3
     */
    public function isS3(): bool
    {
        return $this->storage_type === 's3';
    }
}
