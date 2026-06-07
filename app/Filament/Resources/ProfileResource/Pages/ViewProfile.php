<?php

namespace App\Filament\Resources\ProfileResource\Pages;

use App\Filament\Resources\ProfileResource;
use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\Department;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Faculty;
use App\Models\News;
use App\Models\Question;
use App\Models\StudentReview;
use App\Models\Task;
use App\Models\User;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Collection;

class ViewProfile extends ViewRecord
{
    protected static string $resource = ProfileResource::class;

    protected static string $view = 'filament.pages.view-profile';

    protected static bool $hasBreadcrumbs = false;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->label('Edit Profile')
                ->icon('heroicon-o-pencil-square')
                ->visible(fn (): bool => auth()->user()?->hasRole('super_admin') || $this->record->user_id === auth()->id()),
        ];
    }

    protected function getViewData(): array
    {
        $profile = $this->record->loadMissing([
            'user.roles',
            'department.faculty',
        ]);

        $user = $profile->user;
        $roleName = $user?->getRoleNames()->first() ?? 'user';

        $completion = $this->profileCompletion($profile);

        $common = [
            'user' => $user,
            'profile' => $profile,
            'roleName' => $roleName,
            'roleLabel' => $this->roleLabel($roleName),
            'roleView' => $this->roleView($roleName),
            'department' => $profile?->department?->name ?? 'Not assigned',
            'faculty' => $profile?->department?->faculty?->name ?? 'Not assigned',
            'avatarUrl' => $this->avatarUrl($profile, $user),
            'profileCompletion' => $completion['percentage'],
            'completionFields' => $completion['fields'],
            'statusLabels' => [
                'pending' => 'Pending',
                'in_progress' => 'In Progress',
                'in_review' => 'In Review',
                'completed' => 'Completed',
                'cancelled' => 'Cancelled',
            ],
            'priorityLabels' => [
                'low' => 'Low',
                'medium' => 'Medium',
                'high' => 'High',
            ],
        ];

        $roleData = match ($roleName) {
            'super_admin' => $this->superAdminData(),
            'dean' => $this->deanData($profile),
            'professor' => $this->professorData($user),
            'representative_student' => $this->representativeStudentData($profile, $user),
            default => $this->studentData($profile, $user),
        };

        return array_merge($common, $roleData);
    }

    private function roleLabel(?string $roleName): string
    {
        return $roleName
            ? str($roleName)->replace('_', ' ')->title()->toString()
            : 'User';
    }

    private function roleView(string $roleName): string
    {
        return match ($roleName) {
            'super_admin' => 'filament.pages.profiles.super-admin',
            'dean' => 'filament.pages.profiles.dean',
            'professor' => 'filament.pages.profiles.professor',
            'representative_student' => 'filament.pages.profiles.representative-student',
            default => 'filament.pages.profiles.student',
        };
    }

    private function avatarUrl($profile, ?User $user): string
    {
        return $profile?->image_path
            ? asset('storage/' . $profile->image_path)
            : 'https://ui-avatars.com/api/?name=' . urlencode($user?->name ?? 'User') . '&background=F59E0B&color=ffffff&size=256';
    }

    private function profileCompletion($profile): array
    {
        $fields = [
            'Profile Image' => filled($profile?->image_path),
            'Phone' => filled($profile?->phone),
            'Address' => filled($profile?->address),
            'Department' => filled($profile?->department_id),
            'Bio' => filled($profile?->bio),
        ];

        $completed = collect($fields)->filter()->count();

        return [
            'fields' => $fields,
            'percentage' => (int) round(($completed / count($fields)) * 100),
        ];
    }

    private function departmentIdsForProfile($profile): Collection
    {
        if (! $profile?->department_id) {
            return collect();
        }

        $facultyId = $profile->department?->faculty_id;

        if (! $facultyId) {
            return collect([$profile->department_id]);
        }

        return Department::query()
            ->where('faculty_id', $facultyId)
            ->pluck('id');
    }

    private function superAdminData(): array
    {
        return [
            'stats' => [
                'users' => User::count(),
                'admins' => User::role(['super_admin', 'dean', 'professor'])->count(),
                'students' => User::role(['student', 'representative_student'])->count(),
                'faculties' => Faculty::count(),
                'departments' => Department::count(),
                'courses' => Course::count(),
                'news' => News::count(),
                'tasks' => Task::count(),
            ],
            'roleStats' => [
                'Super Admins' => User::role('super_admin')->count(),
                'Deans' => User::role('dean')->count(),
                'Professors' => User::role('professor')->count(),
                'Representatives' => User::role('representative_student')->count(),
                'Students' => User::role('student')->count(),
            ],
            'recentUsers' => User::query()
                ->with(['roles', 'profile.department'])
                ->latest()
                ->limit(6)
                ->get(),
            'recentNews' => News::query()
                ->with(['user', 'department'])
                ->latest()
                ->limit(5)
                ->get(),
            'recentTasks' => Task::query()
                ->with(['assignedTo', 'createdBy', 'department'])
                ->latest()
                ->limit(5)
                ->get(),
        ];
    }

    private function deanData($profile): array
    {
        $departmentIds = $this->departmentIdsForProfile($profile);

        $professorQuery = User::role('professor')
            ->with('profile.department')
            ->whereHas('profile', fn ($q) => $q->whereIn('department_id', $departmentIds));

        $studentQuery = User::role(['student', 'representative_student'])
            ->with('profile.department')
            ->whereHas('profile', fn ($q) => $q->whereIn('department_id', $departmentIds));

        return [
            'stats' => [
                'departments' => $departmentIds->count(),
                'professors' => (clone $professorQuery)->count(),
                'students' => (clone $studentQuery)->count(),
                'courses' => Course::whereIn('department_id', $departmentIds)->count(),
                'tasks' => Task::whereIn('department_id', $departmentIds)->count(),
                'news' => News::whereIn('department_id', $departmentIds)->count(),
            ],
            'managedDepartments' => Department::query()
                ->with('faculty')
                ->withCount(['profiles', 'courses', 'tasks'])
                ->whereIn('id', $departmentIds)
                ->get(),
            'professors' => (clone $professorQuery)->latest()->limit(6)->get(),
            'students' => (clone $studentQuery)->latest()->limit(6)->get(),
            'courses' => Course::query()
                ->with(['department', 'academicYear', 'owner'])
                ->withCount(['materials', 'exams'])
                ->whereIn('department_id', $departmentIds)
                ->latest()
                ->limit(6)
                ->get(),
            'recentTasks' => Task::query()
                ->with(['assignedTo', 'createdBy', 'department'])
                ->whereIn('department_id', $departmentIds)
                ->latest('updated_at')
                ->limit(5)
                ->get(),
            'recentNews' => News::query()
                ->with(['user', 'department'])
                ->whereIn('department_id', $departmentIds)
                ->latest()
                ->limit(5)
                ->get(),
        ];
    }

    private function professorData(?User $user): array
    {
        $courseIds = Course::query()
            ->where('owner_id', $user?->id)
            ->pluck('id');

        return [
            'stats' => [
                'courses' => $courseIds->count(),
                'materials' => CourseMaterial::whereIn('course_id', $courseIds)->count(),
                'exams' => Exam::whereIn('course_id', $courseIds)->count(),
                'questions' => Question::where(function ($query) use ($user, $courseIds) {
                    $query->where('created_by', $user?->id)
                        ->orWhereIn('course_id', $courseIds);
                })->count(),
                'reviews' => StudentReview::whereIn('course_id', $courseIds)->count(),
                'created_tasks' => Task::where('created_by', $user?->id)->count(),
            ],
            'courses' => Course::query()
                ->with(['department', 'academicYear'])
                ->withCount(['materials', 'exams', 'questions', 'studentReviews'])
                ->where('owner_id', $user?->id)
                ->latest()
                ->limit(8)
                ->get(),
            'recentMaterials' => CourseMaterial::query()
                ->with('course')
                ->where(function ($query) use ($user, $courseIds) {
                    $query->where('uploaded_by', $user?->id)
                        ->orWhereIn('course_id', $courseIds);
                })
                ->latest()
                ->limit(5)
                ->get(),
            'recentExams' => Exam::query()
                ->with('course')
                ->whereIn('course_id', $courseIds)
                ->latest()
                ->limit(5)
                ->get(),
            'recentReviews' => StudentReview::query()
                ->with(['user', 'course'])
                ->whereIn('course_id', $courseIds)
                ->latest()
                ->limit(5)
                ->get(),
            'recentTasks' => Task::query()
                ->with(['assignedTo', 'department'])
                ->where('created_by', $user?->id)
                ->latest('updated_at')
                ->limit(5)
                ->get(),
        ];
    }

    private function studentData($profile, ?User $user): array
    {
        $departmentId = $profile?->department_id;

        $courses = Course::query()
            ->with(['department', 'academicYear', 'owner'])
            ->withCount(['materials', 'exams'])
            ->when($departmentId, fn ($query) => $query->where('department_id', $departmentId), fn ($query) => $query->whereRaw('1 = 0'))
            ->latest()
            ->limit(6)
            ->get();

        $courseIds = $courses->pluck('id');

        $taskBaseQuery = Task::query()
            ->where('assigned_to', $user?->id);

        $averageScore = ExamAttempt::query()
            ->where('student_id', $user?->id)
            ->whereNotNull('score')
            ->avg('score');

        return [
            'courses' => $courses,
            'recentTasks' => (clone $taskBaseQuery)
                ->with('createdBy')
                ->latest('updated_at')
                ->limit(5)
                ->get(),
            'recentExamAttempts' => ExamAttempt::query()
                ->where('student_id', $user?->id)
                ->with(['exam.course'])
                ->latest('updated_at')
                ->limit(5)
                ->get(),
            'recentReviews' => StudentReview::query()
                ->where('user_id', $user?->id)
                ->with('course')
                ->latest()
                ->limit(4)
                ->get(),
            'stats' => [
                'courses' => $courses->count(),
                'available_exams' => $courseIds->isNotEmpty()
                    ? Exam::whereIn('course_id', $courseIds)->count()
                    : 0,
                'completed_exams' => ExamAttempt::where('student_id', $user?->id)->whereNotNull('finished_at')->count(),
                'pending_tasks' => (clone $taskBaseQuery)->whereNotIn('status', ['completed', 'cancelled'])->count(),
                'completed_tasks' => (clone $taskBaseQuery)->where('status', 'completed')->count(),
                'reviews' => StudentReview::where('user_id', $user?->id)->count(),
                'average_score' => $averageScore ? round($averageScore, 1) : null,
            ],
        ];
    }

    private function representativeStudentData($profile, ?User $user): array
    {
        $data = $this->studentData($profile, $user);
        $departmentId = $profile?->department_id;

        $data['representativeStats'] = [
            'department_students' => $departmentId
                ? User::role(['student', 'representative_student'])
                    ->whereHas('profile', fn ($q) => $q->where('department_id', $departmentId))
                    ->count()
                : 0,
            'department_news' => $departmentId ? News::where('department_id', $departmentId)->count() : 0,
            'department_tasks' => $departmentId ? Task::where('department_id', $departmentId)->count() : 0,
        ];

        $data['departmentNews'] = News::query()
            ->with(['user', 'department'])
            ->when($departmentId, fn ($query) => $query->where('department_id', $departmentId), fn ($query) => $query->whereRaw('1 = 0'))
            ->latest()
            ->limit(5)
            ->get();

        return $data;
    }
}