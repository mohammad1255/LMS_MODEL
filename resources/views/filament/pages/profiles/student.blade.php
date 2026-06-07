<div class="rp-page">
    @include('filament.pages.profiles.partials.hero')

    <section class="rp-stats">
        <div class="rp-stat"><div class="rp-stat-top"><span>Current Courses</span><span class="rp-icon">📚</span></div><div class="rp-stat-value">{{ $stats['courses'] }}</div><div class="rp-stat-note">Courses linked to the student's department.</div></div>
        <div class="rp-stat"><div class="rp-stat-top"><span>Pending Tasks</span><span class="rp-icon">📝</span></div><div class="rp-stat-value">{{ $stats['pending_tasks'] }}</div><div class="rp-stat-note">Tasks that still require action.</div></div>
        <div class="rp-stat"><div class="rp-stat-top"><span>Completed Exams</span><span class="rp-icon">✅</span></div><div class="rp-stat-value">{{ $stats['completed_exams'] }}</div><div class="rp-stat-note">Average score: {{ $stats['average_score'] !== null ? $stats['average_score'] . '%' : 'Not available' }}</div></div>
        <div class="rp-stat"><div class="rp-stat-top"><span>Course Reviews</span><span class="rp-icon">💬</span></div><div class="rp-stat-value">{{ $stats['reviews'] }}</div><div class="rp-stat-note">Reviews analyzed by AI.</div></div>
    </section>

    <section class="rp-grid">
        <div class="rp-col">
            <div class="rp-card">
                <div class="rp-card-header"><div><h2 class="rp-card-title">Current Courses</h2><p class="rp-card-subtitle">Courses, materials, exams, and instructors.</p></div><span class="rp-pill">{{ $stats['available_exams'] }} Available Exams</span></div>
                <div class="rp-list">
                    @forelse($courses as $course)
                        @php $yearLabel = $course->academicYear?->label ?? ($course->academicYear?->year_number ? 'Year '.$course->academicYear->year_number : null); @endphp
                        <div class="rp-item">
                            <div><h3 class="rp-item-title">{{ $course->name }}</h3><p class="rp-item-subtitle">{{ $course->code ?? 'No code' }} @if($yearLabel) · {{ $yearLabel }} @endif @if($course->owner) · {{ $course->owner->name }} @endif</p></div>
                            <div class="rp-tags"><span class="rp-tag">{{ $course->materials_count }} Materials</span><span class="rp-tag">{{ $course->exams_count }} Exams</span></div>
                        </div>
                    @empty
                        <div class="rp-empty"><div class="rp-empty-icon">📚</div><strong>No courses found</strong><p>Assign a department to show courses here.</p></div>
                    @endforelse
                </div>
            </div>

            <div class="rp-card">
                <div class="rp-card-header"><div><h2 class="rp-card-title">Assigned Tasks</h2><p class="rp-card-subtitle">Recent tasks with status, priority, and deadline.</p></div></div>
                <div class="rp-list">
                    @forelse($recentTasks as $task)
                        @php
                            $statusClass = 'rp-status-'.($task->status ?? 'pending');
                            $priorityClass = 'rp-priority-'.($task->priority ?? 'medium');
                            $isOverdue = $task->due_date && $task->due_date->isPast() && ! in_array($task->status, ['completed','cancelled']);
                        @endphp
                        <div class="rp-item">
                            <div><h3 class="rp-item-title">{{ $task->title }}</h3><p class="rp-item-subtitle">Created by {{ $task->createdBy?->name ?? 'System' }} @if($task->due_date) · Due {{ $task->due_date->format('M d, Y') }} @endif</p></div>
                            <div class="rp-tags"><span class="rp-tag {{ $statusClass }}">{{ $statusLabels[$task->status] ?? str($task->status)->replace('_',' ')->title() }}</span><span class="rp-tag {{ $priorityClass }}">{{ $priorityLabels[$task->priority] ?? str($task->priority)->title() }} Priority</span>@if($isOverdue)<span class="rp-tag rp-status-cancelled">Overdue</span>@endif</div>
                        </div>
                    @empty
                        <div class="rp-empty"><div class="rp-empty-icon">📝</div><strong>No tasks assigned</strong><p>Assigned tasks will appear here.</p></div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="rp-col">
            @include('filament.pages.profiles.partials.contact')
        </div>
    </section>

    <section class="rp-grid-even">
        <div class="rp-card">
            <div class="rp-card-header"><div><h2 class="rp-card-title">Exam Activity</h2><p class="rp-card-subtitle">Latest submitted exam attempts and scores.</p></div></div>
            <div class="rp-list">
                @forelse($recentExamAttempts as $attempt)
                    <div class="rp-item"><div><h3 class="rp-item-title">{{ $attempt->exam?->title ?? 'Exam' }}</h3><p class="rp-item-subtitle">{{ $attempt->exam?->course?->name ?? 'Course not set' }}</p></div><div class="rp-tags"><span class="rp-tag rp-status-completed">{{ $attempt->score !== null ? $attempt->score.'%' : '—' }}</span><span class="rp-tag">{{ $attempt->finished_at ? $attempt->finished_at->format('M d, Y') : 'Not finished' }}</span></div></div>
                @empty
                    <div class="rp-empty"><div class="rp-empty-icon">🎓</div><strong>No exam attempts</strong><p>Completed exam attempts will appear here.</p></div>
                @endforelse
            </div>
        </div>

        <div class="rp-card">
            <div class="rp-card-header"><div><h2 class="rp-card-title">Course Reviews & AI Feedback</h2><p class="rp-card-subtitle">Latest course reviews with AI sentiment classification.</p></div></div>
            <div class="rp-list">
                @forelse($recentReviews as $review)
                    @php $label = strtolower($review->predicted_label ?? 'neutral'); $reviewClass = match($label) { 'positive' => 'rp-status-completed', 'negative' => 'rp-status-cancelled', default => 'rp-status-pending' }; @endphp
                    <div class="rp-item"><div><h3 class="rp-item-title">{{ $review->course?->name ?? 'Course' }}</h3><p class="rp-item-subtitle rp-review-text">{{ $review->review_text }}</p></div><div class="rp-tags"><span class="rp-tag {{ $reviewClass }}">{{ $review->predicted_label ?? 'Neutral' }}</span><span class="rp-tag">Confidence: {{ $review->confidence_score !== null ? round($review->confidence_score, 1).'%' : '—' }}</span></div></div>
                @empty
                    <div class="rp-empty"><div class="rp-empty-icon">💬</div><strong>No course reviews</strong><p>AI-analyzed course reviews will appear here.</p></div>
                @endforelse
            </div>
        </div>
    </section>
</div>