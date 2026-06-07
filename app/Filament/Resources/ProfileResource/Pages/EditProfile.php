<?php

namespace App\Filament\Resources\ProfileResource\Pages;

use App\Filament\Resources\ProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditProfile extends EditRecord
{
    protected static string $resource = ProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make()
                ->label('View Profile')
                ->icon('heroicon-o-eye'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return ProfileResource::getUrl('view', [
            'record' => $this->record?->id ?? Auth::user()?->profile?->id,
        ]);
    }
}