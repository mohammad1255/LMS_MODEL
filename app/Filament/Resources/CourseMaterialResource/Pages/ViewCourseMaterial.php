<?php

namespace App\Filament\Resources\CourseMaterialResource\Pages;

use App\Filament\Resources\CourseMaterialResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ViewCourseMaterial extends ViewRecord
{
    protected static string $resource = CourseMaterialResource::class;

    protected static string $view = 'filament.pages.view-course-material';

    public bool $isProcessingAi = false;

    public function getTitle(): string
    {
        return $this->record->title;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('download_file')
                ->label('Open File')
                ->icon('heroicon-o-document-arrow-down')
                ->url(fn () => $this->record->file_path
                    ? asset('storage/' . $this->record->file_path)
                    : null)
                ->openUrlInNewTab()
                ->visible(fn () => filled($this->record->file_path)),

            Actions\EditAction::make()
                ->visible(fn () => CourseMaterialResource::canManageMaterial($this->record)),
        ];
    }

    public function extractAndSummarize(): void
    {
        $this->isProcessingAi = true;

        try {
            Log::info('AI Extract & Summarize button clicked.', [
                'material_id' => $this->record->id,
                'file_path' => $this->record->file_path,
            ]);

            if (! filled($this->record->file_path)) {
                Notification::make()
                    ->title('No PDF file found.')
                    ->body('This lecture does not have a PDF file.')
                    ->warning()
                    ->send();

                return;
            }

            $fullPath = Storage::disk('public')->path($this->record->file_path);

            Log::info('Resolved PDF path.', [
                'full_path' => $fullPath,
                'exists' => file_exists($fullPath),
            ]);

            if (! file_exists($fullPath)) {
                Notification::make()
                    ->title('PDF file not found.')
                    ->body('The uploaded file does not exist in storage. Please upload it again.')
                    ->danger()
                    ->send();

                return;
            }

            $aiUrl = rtrim(env('AI_API_URL', 'http://127.0.0.1:5000'), '/');

            Log::info('Sending PDF to Flask AI service.', [
                'url' => $aiUrl . '/summarize-pdf',
            ]);

            $response = Http::timeout(300)
                ->attach(
                    'file',
                    file_get_contents($fullPath),
                    basename($this->record->file_path)
                )
                ->post($aiUrl . '/summarize-pdf');

            Log::info('Flask AI response received.', [
                'status' => $response->status(),
                'body_start' => mb_substr($response->body(), 0, 500),
            ]);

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

            $extractedText = $data['extracted_text'] ?? $data['text'] ?? null;
            $summary = $data['final_summary'] ?? $data['summary'] ?? null;

            if (! filled($extractedText) && ! filled($summary)) {
                Notification::make()
                    ->title('No result returned.')
                    ->body('The AI service did not return extracted text or summary.')
                    ->warning()
                    ->send();

                return;
            }

            $this->record->update([
                'extracted_text' => $extractedText,
                'ai_summary' => $summary,
                'ai_summary_parts' => $data['parts'] ?? [],
                'ai_paragraphs_count' => $data['paragraphs_count'] ?? null,
                'ai_chunks_count' => $data['chunks_count'] ?? null,
            ]);

            $this->record->refresh();

            Notification::make()
                ->title('Extracted and summarized successfully.')
                ->body(
                    'Paragraphs: '
                    . ($data['paragraphs_count'] ?? 0)
                    . ' | Chunks: '
                    . ($data['chunks_count'] ?? 0)
                )
                ->success()
                ->send();

        } catch (\Throwable $e) {
            Log::error('AI Extract & Summarize failed.', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            Notification::make()
                ->title('Error during AI processing')
                ->body($e->getMessage())
                ->danger()
                ->send();

        } finally {
            $this->isProcessingAi = false;
        }
    }
}