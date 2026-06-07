<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsResource\Pages;
use App\Models\News;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Table;

class NewsResource extends Resource
{
    protected static ?string $model = News::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationLabel = 'News Feed';

    protected static ?string $modelLabel = 'News Post';

    protected static ?string $pluralModelLabel = 'News Feed';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Post Content')
                    ->description('Create a clear and professional university announcement.')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Post Title')
                            ->placeholder('Write a short and clear title...')
                            ->required()
                            ->maxLength(180)
                            ->columnSpanFull(),

                        Forms\Components\Select::make('audience_type')
                            ->label('Audience')
                            ->options([
                                'global' => 'All University',
                                'department_only' => 'My Department Only',
                            ])
                            ->default('global')
                            ->required()
                            ->visible(fn () => auth()->user()?->hasAnyRole([
                                'super_admin',
                                'professor',
                                'dean',
                                'representative_student',
                            ])),

                        Forms\Components\RichEditor::make('body')
                            ->label('Post Body')
                            ->placeholder('Write the announcement details here...')
                            ->required()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'bulletList',
                                'orderedList',
                                'link',
                                'blockquote',
                                'codeBlock',
                                'undo',
                                'redo',
                            ])
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('images')
    ->label('Post Images')
    ->multiple()
    ->image()
    ->disk('public')
    ->visibility('public')
    ->directory('news-images')
    ->reorderable()
    ->maxFiles(6)
    ->maxSize(4096)
    ->openable()
    ->downloadable()
    ->imagePreviewHeight('180')
    ->helperText('Upload up to 6 images.')
    ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ViewColumn::make('post_card')
                    ->label('')
                    ->view('filament.resources.news-resource.card', fn ($record) => [
                        'record' => $record,
                    ]),
            ])
            ->contentGrid([
                'md' => 1,
                'xl' => 1,
            ])
            ->paginated([5, 10, 20])
            ->defaultPaginationPageOption(5)
            ->recordUrl(null)
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('audience_type')
                    ->label('Audience')
                    ->options([
                        'global' => 'All University',
                        'department_only' => 'Department Only',
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNews::route('/'),
            'create' => Pages\CreateNews::route('/create'),
            'edit' => Pages\EditNews::route('/{record}/edit'),
            'view' => Pages\ViewNews::route('/{record}'),
        ];
    }
}