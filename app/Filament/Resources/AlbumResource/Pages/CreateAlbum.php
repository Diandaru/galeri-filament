<?php

namespace App\Filament\Resources\AlbumResource\Pages;

use App\Filament\Resources\AlbumResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateAlbum extends CreateRecord
{
    protected static string $resource = AlbumResource::class;
    
    // Perbaikan: "protected" bukan "rotected"
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    
    // Ubah pesan sukses
    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Album berhasil ditambahkan'; // Ganti "Media" jadi "Album"
    }
}