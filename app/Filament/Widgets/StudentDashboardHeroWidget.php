<?php

namespace App\Filament\Widgets;

use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\StudentMaterialProgress;
use Filament\Widgets\Widget;

class StudentDashboardHeroWidget extends Widget
{
    protected static string $view = 'filament.widgets.student-dashboard-hero';

    protected int|string|array $columnSpan = 'full';

    protected static bool $isLazy = false;

    public static function canView(): bool
    {
        return auth()->user()?->hasRole('student') ?? false;
    }

    protected function getViewData(): array
    {
        $user = auth()->user()?->loadMissing('profile.department.faculty');
        $departmentId = $user?->profile?->department_id;

        $courses = Course::query()
            ->when($departmentId, fn ($query) => $query->where('department_id', $departmentId))
            ->when(! $departmentId, fn ($query) => $query->whereRaw('1 = 0'))
            ->get();

        $courseIds = $courses->pluck('id');

        $totalMaterials = CourseMaterial::query()
            ->whereIn('course_id', $courseIds)
            ->count();

        $studiedMaterials = StudentMaterialProgress::query()
            ->where('student_id', $user?->id)
            ->whereNotNull('completed_at')
            ->whereHas('material', fn ($query) => $query->whereIn('course_id', $courseIds))
            ->count();

        $totalExams = Exam::query()
            ->whereIn('course_id', $courseIds)
            ->count();

        $completedExams = ExamAttempt::query()
            ->where('student_id', $user?->id)
            ->whereNotNull('finished_at')
            ->whereHas('exam', fn ($query) => $query->whereIn('course_id', $courseIds))
            ->distinct('exam_id')
            ->count('exam_id');

        $totalUnits = $totalMaterials + $totalExams;
        $completedUnits = $studiedMaterials + $completedExams;

        $overallProgress = $totalUnits > 0
            ? round(($completedUnits / $totalUnits) * 100)
            : 0;

        return [
            'user' => $user,
            'profile' => $user?->profile,
            'department' => $user?->profile?->department?->name ?? 'Not assigned',
            'faculty' => $user?->profile?->department?->faculty?->name ?? 'Not assigned',
            'stats' => [
                'courses' => $courses->count(),
                'total_materials' => $totalMaterials,
                'studied_materials' => $studiedMaterials,
                'total_exams' => $totalExams,
                'completed_exams' => $completedExams,
                'overall_progress' => $overallProgress,
            ],
        ];
    }
}