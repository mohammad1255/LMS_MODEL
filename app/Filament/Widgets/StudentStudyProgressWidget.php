<?php

namespace App\Filament\Widgets;

use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\StudentMaterialProgress;
use Filament\Widgets\Widget;

class StudentStudyProgressWidget extends Widget
{
    protected static string $view = 'filament.widgets.student-study-progress';

    protected int|string|array $columnSpan = 'full';

    protected static bool $isLazy = false;

    public static function canView(): bool
    {
        return auth()->user()?->hasRole('student') ?? false;
    }

    protected function getViewData(): array
    {
        $user = auth()->user()?->loadMissing('profile.department');
        $departmentId = $user?->profile?->department_id;

        $courses = Course::query()
            ->with(['owner:id,name', 'academicYear'])
            ->when($departmentId, fn ($query) => $query->where('department_id', $departmentId))
            ->when(! $departmentId, fn ($query) => $query->whereRaw('1 = 0'))
            ->orderBy('academic_year_id')
            ->orderBy('name')
            ->get()
            ->map(function ($course) use ($user) {
                $materialIds = CourseMaterial::query()
                    ->where('course_id', $course->id)
                    ->pluck('id');

                $examIds = Exam::query()
                    ->where('course_id', $course->id)
                    ->pluck('id');

                $totalMaterials = $materialIds->count();

                $studiedMaterials = StudentMaterialProgress::query()
                    ->where('student_id', $user?->id)
                    ->whereIn('course_material_id', $materialIds)
                    ->whereNotNull('completed_at')
                    ->count();

                $totalExams = $examIds->count();

                $completedExams = ExamAttempt::query()
                    ->where('student_id', $user?->id)
                    ->whereIn('exam_id', $examIds)
                    ->whereNotNull('finished_at')
                    ->distinct('exam_id')
                    ->count('exam_id');

                $studyProgress = $totalMaterials > 0
                    ? round(($studiedMaterials / $totalMaterials) * 100)
                    : 0;

                $examProgress = $totalExams > 0
                    ? round(($completedExams / $totalExams) * 100)
                    : 0;

                $totalUnits = $totalMaterials + $totalExams;
                $completedUnits = $studiedMaterials + $completedExams;

                $overallProgress = $totalUnits > 0
                    ? round(($completedUnits / $totalUnits) * 100)
                    : 0;

                $course->progress = [
                    'total_materials' => $totalMaterials,
                    'studied_materials' => $studiedMaterials,
                    'total_exams' => $totalExams,
                    'completed_exams' => $completedExams,
                    'study_progress' => $studyProgress,
                    'exam_progress' => $examProgress,
                    'overall_progress' => $overallProgress,
                ];

                return $course;
            });

        $focusCourse = $courses
            ->filter(fn ($course) => ($course->progress['overall_progress'] ?? 0) < 100)
            ->sortBy(fn ($course) => $course->progress['overall_progress'] ?? 0)
            ->first();

        return [
            'courses' => $courses,
            'focusCourse' => $focusCourse,
        ];
    }
}