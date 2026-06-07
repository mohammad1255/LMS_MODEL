<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('course_materials', function (Blueprint $table) {
            $table->longText('ai_summary')->nullable()->after('extracted_text');
            $table->json('ai_summary_parts')->nullable()->after('ai_summary');
            $table->unsignedInteger('ai_paragraphs_count')->nullable()->after('ai_summary_parts');
            $table->unsignedInteger('ai_chunks_count')->nullable()->after('ai_paragraphs_count');
        });
    }

    public function down(): void
    {
        Schema::table('course_materials', function (Blueprint $table) {
            $table->dropColumn([
                'ai_summary',
                'ai_summary_parts',
                'ai_paragraphs_count',
                'ai_chunks_count',
            ]);
        });
    }
};