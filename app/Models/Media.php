<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $fillable = [
        'album_id',
        'title',
        'description',
        'file_path',
        'file_name',
        'mime_type'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($media) {
            self::setFileAttributes($media);
        });
        
        static::updating(function ($media) {
            // Jika file_path berubah, update file_name dan mime_type
            if ($media->isDirty('file_path')) {
                self::setFileAttributes($media);
            }
        });
    }
    
    private static function setFileAttributes($media)
    {
        if (!empty($media->file_path)) {
            // Set file_name jika kosong
            if (empty($media->file_name)) {
                $media->file_name = basename($media->file_path);
            }
            
            // Set mime_type jika kosong
            if (empty($media->mime_type)) {
                $fullPath = storage_path('app/public/' . $media->file_path);
                
                if (file_exists($fullPath)) {
                    $media->mime_type = mime_content_type($fullPath);
                } else {
                    // Fallback: deteksi dari extension
                    $extension = strtolower(pathinfo($media->file_path, PATHINFO_EXTENSION));
                    $media->mime_type = self::getMimeTypeFromExtension($extension);
                }
            }
        }
    }
    
    private static function getMimeTypeFromExtension($extension)
    {
        $mimeTypes = [
            // Images
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            
            // Videos
            'mp4' => 'video/mp4',
            'avi' => 'video/x-msvideo',
            'mov' => 'video/quicktime',
            'wmv' => 'video/x-ms-wmv',
            
            // Audio
            'mp3' => 'audio/mpeg',
            'wav' => 'audio/wav',
            'ogg' => 'audio/ogg',
            
            // Documents
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'ppt' => 'application/vnd.ms-powerpoint',
            'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        ];
        
        return $mimeTypes[$extension] ?? 'application/octet-stream';
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    public function getFileUrlAttribute(): string
    {
        return Storage::url($this->file_path);
    }
}