<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseMaterial extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'file_path',
        'extracted_text',
        'ai_summary',
        'ai_summary_parts',
        'ai_paragraphs_count',
        'ai_chunks_count',
        'uploaded_by',
    ];

    protected $casts = [
        'ai_summary_parts' => 'array',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function studentProgress()
    {
        return $this->hasMany(\App\Models\StudentMaterialProgress::class, 'course_material_id');
    }
}