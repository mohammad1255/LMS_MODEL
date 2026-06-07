<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseMaterialResource\Pages;
use App\Models\Course;
use App\Models\CourseMaterial;
use Filament\Forms;
use Filament\Forms\Components\Actions;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class CourseMaterialResource extends Resource
{
    protected static ?string $model = CourseMaterial::class;

    protected static ?string $navigationGroup = 'Courses & Exams';

    protected static ?string $navigationIcon = 'heroicon-o-document-arrow-down';

    protected static ?string $navigationLabel = 'Course Materials';

    public static function canCreate(): bool
    {
        $user = Auth::user();

        return $user && $user->hasAnyRole([
            'super_admin',
            'professor',
        ]);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()
            ->with([
                'course',
                'uploader',
            ]);

        $user = Auth::user();

        if (! $user) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->hasRole('super_admin')) {
            return $query;
        }

        if ($user->hasRole('professor')) {
            return $query->whereHas('course', function (Builder $courseQuery) use ($user) {
                $courseQuery->where('owner_id', $user->id);
            });
        }

        if ($user->hasAnyRole(['student', 'representative_student', 'dean'])) {
            $departmentId = $user->profile?->department_id;

            if (! $departmentId) {
                return $query->whereRaw('1 = 0');
            }

            return $query->whereHas('course', function (Builder $courseQuery) use ($departmentId) {
                $courseQuery->where('department_id', $departmentId);
            });
        }

        return $query->whereRaw('1 = 0');
    }

    public static function canManageMaterial(CourseMaterial $material): bool
    {
        $user = Auth::user();

        if (! $user) {
            return false;
        }

        if ($user->hasRole('super_admin')) {
            return true;
        }

        if ($user->hasRole('professor')) {
            return $material->course?->owner_id === $user->id;
        }

        return false;
    }

    public static function canView($record): bool
    {
        $user = Auth::user();

        if (! $user) {
            return false;
        }

        if ($user->hasRole('super_admin')) {
            return true;
        }

        if ($user->hasRole('professor')) {
            return $record->course?->owner_id === $user->id;
        }

        if ($user->hasAnyRole(['student', 'representative_student', 'dean'])) {
            return $record->course?->department_id === $user->profile?->department_id;
        }

        return false;
    }

    public static function canEdit($record): bool
    {
        return static::canManageMaterial($record);
    }

    public static function canDelete($record): bool
    {
        return static::canManageMaterial($record);
    }

    public static function shouldRegisterNavigation(): bool
    {
        $user = Auth::user();

        return $user && $user->hasAnyRole([
            'super_admin',
            'dean',
            'professor',
        ]);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Material Information')
                    ->schema([
                        Forms\Components\Select::make('course_id')
                            ->label('Course')
                            ->options(function () {
                                $user = Auth::user();

                                if (! $user) {
                                    return [];
                                }

                                if ($user->hasRole('super_admin')) {
                                    return Course::query()
                                        ->orderBy('name')
                                        ->pluck('name', 'id')
                                        ->toArray();
                                }

                                if ($user->hasRole('professor')) {
                                    return Course::query()
                                        ->where('owner_id', $user->id)
                                        ->orderBy('name')
                                        ->pluck('name', 'id')
                                        ->toArray();
                                }

                                return [];
                            })
                            ->required()
                            ->searchable()
                            ->preload(),

                        Forms\Components\TextInput::make('title')
                            ->label('Lecture Title')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\FileUpload::make('file_path')
                            ->label('PDF File')
                            ->directory('course-materials')
                            ->disk('public')
                            ->acceptedFileTypes(['application/pdf'])
                            ->downloadable()
                            ->openable()
                            ->nullable(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('AI Processing')
                    ->description('Upload a PDF file, then click Extract & Summarize to send the file to the Flask AI service and fill the extracted text and summary automatically.')
                    ->schema([
                        Actions::make([
                            Action::make('extract_and_summarize')
                                ->label('Extract & Summarize')
                                ->icon('heroicon-m-sparkles')
                                ->color('warning')
                                ->action(function (Forms\Get $get, Forms\Set $set) {
                                    $fileState = $get('file_path');

                                    if (empty($fileState)) {
                                        Notification::make()
                                            ->title('Please upload a PDF file first.')
                                            ->danger()
                                            ->send();

                                        return;
                                    }

                                    $fullPath = null;
                                    $originalName = 'document.pdf';

                                    try {
                                        if (is_array($fileState)) {
                                            $fileState = reset($fileState);
                                        }

                                        if ($fileState instanceof TemporaryUploadedFile) {
                                            $fullPath = $fileState->getRealPath();
                                            $originalName = $fileState->getClientOriginalName();
                                        } elseif (is_string($fileState) && filled($fileState)) {
                                            $fullPath = Storage::disk('public')->path($fileState);
                                            $originalName = basename($fileState);
                                        }

                                        if (! $fullPath || ! file_exists($fullPath)) {
                                            Notification::make()
                                                ->title('File not found.')
                                                ->body('Please upload the PDF again.')
                                                ->danger()
                                                ->send();

                                            return;
                                        }

                                        $response = Http::timeout(300)
                                            ->attach(
                                                'file',
                                                file_get_contents($fullPath),
                                                $originalName
                                            )
                                            ->post(
                                                rtrim(env('AI_API_URL', 'http://127.0.0.1:5000'), '/')
                                                . '/summarize-pdf'
                                            );

                                        if (! $response->successful()) {
                                            Notification::make()
                                                ->title('AI request failed.')
                                                ->body($response->body())
                                                ->danger()
                                                ->send();

                                            return;
                                        }

                                        $data = $response->json();

                                        if (! ($data['success'] ?? false)) {
                                            Notification::make()
                                                ->title('AI processing failed.')
                                                ->body($data['error'] ?? 'Unknown AI error.')
                                                ->danger()
                                                ->send();

                                            return;
                                        }

                                        $extractedText = $data['extracted_text'] ?? $data['text'] ?? '';
                                        $summary = $data['final_summary'] ?? $data['summary'] ?? '';

                                        if (! filled($extractedText) && ! filled($summary)) {
                                            Notification::make()
                                                ->title('No AI result returned.')
                                                ->body('The AI service did not return extracted text or summary.')
                                                ->warning()
                                                ->send();

                                            return;
                                        }

                                        $set('extracted_text', $extractedText);
                                        $set('ai_summary', $summary);
                                        $set('ai_summary_parts', $data['parts'] ?? []);
                                        $set('ai_paragraphs_count', $data['paragraphs_count'] ?? null);
                                        $set('ai_chunks_count', $data['chunks_count'] ?? null);

                                        Notification::make()
                                            ->title('PDF extracted and summarized successfully.')
                                            ->body(
                                                'Paragraphs: '
                                                . ($data['paragraphs_count'] ?? 0)
                                                . ' | Chunks: '
                                                . ($data['chunks_count'] ?? 0)
                                            )
                                            ->success()
                                            ->send();
                                    } catch (\Throwable $e) {
                                        Notification::make()
                                            ->title('Error during AI processing')
                                            ->body($e->getMessage())
                                            ->danger()
                                            ->send();
                                    }
                                }),
                        ])
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('extracted_text')
                            ->label('Extracted Text')
                            ->rows(10)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('ai_summary')
                            ->label('AI Summary')
                            ->rows(8)
                            ->columnSpanFull(),

                        Forms\Components\Hidden::make('ai_summary_parts'),

                        Forms\Components\Hidden::make('ai_paragraphs_count'),

                        Forms\Components\Hidden::make('ai_chunks_count'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('course.name')
                    ->label('Course')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('title')
                    ->label('Lecture Title')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('uploader.name')
                    ->label('Uploaded by')
                    ->toggleable(),

                Tables\Columns\IconColumn::make('extracted_text')
                    ->label('Extracted')
                    ->boolean()
                    ->state(fn (CourseMaterial $record): bool => filled($record->extracted_text)),

                Tables\Columns\IconColumn::make('ai_summary')
                    ->label('Summarized')
                    ->boolean()
                    ->state(fn (CourseMaterial $record): bool => filled($record->ai_summary)),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('View Lecture')
                    ->icon('heroicon-o-eye'),

                Tables\Actions\EditAction::make()
                    ->visible(fn (CourseMaterial $record) => static::canManageMaterial($record)),

                Tables\Actions\DeleteAction::make()
                    ->visible(fn (CourseMaterial $record) => static::canManageMaterial($record)),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()
                    ->visible(fn () => Auth::user()?->hasRole('super_admin')),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListCourseMaterials::route('/'),
            'create' => Pages\CreateCourseMaterial::route('/create'),
            'view'   => Pages\ViewCourseMaterial::route('/{record}'),
            'edit'   => Pages\EditCourseMaterial::route('/{record}/edit'),
        ];
    }
}