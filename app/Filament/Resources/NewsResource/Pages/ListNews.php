<?php

namespace App\Filament\Resources\NewsResource\Pages;

use App\Models\News;
use Filament\Actions\CreateAction;
use App\Filament\Resources\NewsResource;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListNews extends ListRecords
{
    protected static string $resource = NewsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Create New Post')
                ->icon('heroicon-o-plus-circle')
                ->button()
                ->color('primary'),
        ];
    }

    protected function getTableQuery(): Builder
    {
        return News::query()
            ->visibleTo(auth()->user())
            ->with([
                'user.profile.department',
                'department',
            ])
            ->withCount([
                'comments',
                'reactions',
            ]);
    }
}