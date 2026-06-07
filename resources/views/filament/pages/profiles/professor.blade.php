<div class="rp-page">
    @include('filament.pages.profiles.partials.hero')

    <section class="rp-stats">
        <div class="rp-stat"><div class="rp-stat-top"><span>My Courses</span><span class="rp-icon">📚</span></div><div class="rp-stat-value">{{ $stats['courses'] }}</div><div class="rp-stat-note">Courses owned by the professor.</div></div>
        <div class="rp-stat"><div class="rp-stat-top"><span>Materials</span><span class="rp-icon">📄</span></div><div class="rp-stat-value">{{ $stats['materials'] }}</div><div class="rp-stat-note">Uploaded/linked course materials.</div></div>
        <div class="rp-stat"><div class="rp-stat-top"><span>Exams</span><span class="rp-icon">🧪</span></div><div class="rp-stat-value">{{ $stats['exams'] }}</div><div class="rp-stat-note">Exams created for owned courses.</div></div>
        <div class="rp-stat"><div class="rp-stat-top"><span>Reviews</span><span class="rp-icon">💬</span></div><div class="rp-stat-value">{{ $stats['reviews'] }}</div><div class="rp-stat-note">Student feedback on owned courses.</div></div>
    </section>

    <section class="rp-grid">
        <div class="rp-col">
            <div class="rp-card">
                <div class="rp-card-header"><div><h2 class="rp-card-title">Teaching Courses</h2><p class="rp-card-subtitle">Courses, questions, exams, and student reviews.</p></div><span class="rp-pill">{{ $stats['questions'] }} Questions</span></div>
                <div class="rp-list">
                    @forelse($courses as $course)
                        <div class="rp-item"><div><h3 class="rp-item-title">{{ $course->name }}</h3><p class="rp-item-subtitle">{{ $course->code ?? 'No code' }} · {{ $course->department?->name ?? 'No department' }}</p></div><div class="rp-tags"><span class="rp-tag">{{ $course->materials_count }} Materials</span><span class="rp-tag">{{ $course->exams_count }} Exams</span><span class="rp-tag">{{ $course->student_reviews_count }} Reviews</span></div></div>
                    @empty
                        <div class="rp-empty"><div class="rp-empty-icon">📚</div><strong>No courses assigned</strong><p>Courses owned by this professor will appear here.</p></div>
                    @endforelse
                </div>
            </div>

            <div class="rp-card">
                <div class="rp-card-header"><div><h2 class="rp-card-title">Recent Course Materials</h2><p class="rp-card-subtitle">Latest materials uploaded or linked to owned courses.</p></div></div>
                <div class="rp-list">
                    @forelse($recentMaterials as $material)
                        <div class="rp-item"><div><h3 class="rp-item-title">{{ $material->title }}</h3><p class="rp-item-subtitle">{{ $material->course?->name ?? 'Course not set' }}</p></div><div class="rp-tags"><span class="rp-tag">{{ $material->created_at?->format('M d, Y') }}</span></div></div>
                    @empty
                        <div class="rp-empty"><div class="rp-empty-icon">📄</div><strong>No materials</strong><p>Uploaded materials will appear here.</p></div>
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
            <div class="rp-card-header"><div><h2 class="rp-card-title">Recent Exams</h2><p class="rp-card-subtitle">Exams under professor courses.</p></div></div>
            <div class="rp-list">
                @forelse($recentExams as $exam)
                    <div class="rp-item"><div><h3 class="rp-item-title">{{ $exam->title }}</h3><p class="rp-item-subtitle">{{ $exam->course?->name ?? 'Course not set' }}</p></div><div class="rp-tags"><span class="rp-tag">{{ $exam->is_practice ? 'Practice' : 'Official' }}</span><span class="rp-tag">{{ $exam->created_at?->format('M d, Y') }}</span></div></div>
                @empty
                    <div class="rp-empty"><div class="rp-empty-icon">🧪</div><strong>No exams</strong><p>Exams will appear here.</p></div>
                @endforelse
            </div>
        </div>

        <div class="rp-card">
            <div class="rp-card-header"><div><h2 class="rp-card-title">Student Reviews</h2><p class="rp-card-subtitle">Latest AI-analyzed feedback on professor courses.</p></div></div>
            <div class="rp-list">
                @forelse($recentReviews as $review)
                    <div class="rp-item"><div><h3 class="rp-item-title">{{ $review->course?->name ?? 'Course' }}</h3><p class="rp-item-subtitle rp-review-text">{{ $review->review_text }}</p></div><div class="rp-tags"><span class="rp-tag">{{ $review->user?->name ?? 'Student' }}</span><span class="rp-tag">{{ $review->predicted_label ?? 'Neutral' }}</span></div></div>
                @empty
                    <div class="rp-empty"><div class="rp-empty-icon">💬</div><strong>No reviews</strong><p>Student course reviews will appear here.</p></div>
                @endforelse
            </div>
        </div>
    </section>
</div>