<div class="rp-page">
    @include('filament.pages.profiles.partials.hero')

    <section class="rp-stats">
        <div class="rp-stat"><div class="rp-stat-top"><span>Managed Departments</span><span class="rp-icon">🏛️</span></div><div class="rp-stat-value">{{ $stats['departments'] }}</div><div class="rp-stat-note">Departments under the dean's faculty scope.</div></div>
        <div class="rp-stat"><div class="rp-stat-top"><span>Professors</span><span class="rp-icon">👨‍🏫</span></div><div class="rp-stat-value">{{ $stats['professors'] }}</div><div class="rp-stat-note">Professors in managed departments.</div></div>
        <div class="rp-stat"><div class="rp-stat-top"><span>Students</span><span class="rp-icon">🎓</span></div><div class="rp-stat-value">{{ $stats['students'] }}</div><div class="rp-stat-note">Students and representatives in scope.</div></div>
        <div class="rp-stat"><div class="rp-stat-top"><span>Courses</span><span class="rp-icon">📚</span></div><div class="rp-stat-value">{{ $stats['courses'] }}</div><div class="rp-stat-note">Courses in managed departments.</div></div>
    </section>

    <section class="rp-grid">
        <div class="rp-col">
            <div class="rp-card">
                <div class="rp-card-header"><div><h2 class="rp-card-title">Managed Departments</h2><p class="rp-card-subtitle">Academic departments connected to the dean's faculty.</p></div><span class="rp-pill">{{ $stats['tasks'] }} Tasks</span></div>
                <div class="rp-list">
                    @forelse($managedDepartments as $departmentItem)
                        <div class="rp-item"><div><h3 class="rp-item-title">{{ $departmentItem->name }}</h3><p class="rp-item-subtitle">{{ $departmentItem->faculty?->name ?? 'No faculty' }}</p></div><div class="rp-tags"><span class="rp-tag">{{ $departmentItem->profiles_count }} Profiles</span><span class="rp-tag">{{ $departmentItem->courses_count }} Courses</span><span class="rp-tag">{{ $departmentItem->tasks_count }} Tasks</span></div></div>
                    @empty
                        <div class="rp-empty"><div class="rp-empty-icon">🏛️</div><strong>No departments found</strong><p>Assign a department/faculty to this dean profile.</p></div>
                    @endforelse
                </div>
            </div>

            <div class="rp-card">
                <div class="rp-card-header"><div><h2 class="rp-card-title">Department Courses</h2><p class="rp-card-subtitle">Courses running inside managed departments.</p></div></div>
                <div class="rp-list">
                    @forelse($courses as $course)
                        <div class="rp-item"><div><h3 class="rp-item-title">{{ $course->name }}</h3><p class="rp-item-subtitle">{{ $course->department?->name ?? 'No department' }} · {{ $course->owner?->name ?? 'No professor assigned' }}</p></div><div class="rp-tags"><span class="rp-tag">{{ $course->materials_count }} Materials</span><span class="rp-tag">{{ $course->exams_count }} Exams</span></div></div>
                    @empty
                        <div class="rp-empty"><div class="rp-empty-icon">📚</div><strong>No courses</strong><p>Department courses will appear here.</p></div>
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
            <div class="rp-card-header"><div><h2 class="rp-card-title">Professors in Scope</h2><p class="rp-card-subtitle">Latest professor profiles under the managed departments.</p></div></div>
            <div class="rp-list">
                @forelse($professors as $professor)
                    <div class="rp-item"><div><h3 class="rp-item-title">{{ $professor->name }}</h3><p class="rp-item-subtitle">{{ $professor->email }}</p></div><div class="rp-tags"><span class="rp-tag">{{ $professor->profile?->department?->name ?? 'No department' }}</span></div></div>
                @empty
                    <div class="rp-empty"><div class="rp-empty-icon">👨‍🏫</div><strong>No professors</strong><p>Professors will appear here.</p></div>
                @endforelse
            </div>
        </div>

        <div class="rp-card">
            <div class="rp-card-header"><div><h2 class="rp-card-title">Recent Department News</h2><p class="rp-card-subtitle">Latest news related to managed departments.</p></div><span class="rp-pill">{{ $stats['news'] }} News</span></div>
            <div class="rp-list">
                @forelse($recentNews as $news)
                    <div class="rp-item"><div><h3 class="rp-item-title">{{ $news->title }}</h3><p class="rp-item-subtitle">{{ $news->department?->name ?? 'General' }} · {{ $news->user?->name ?? 'System' }}</p></div><div class="rp-tags"><span class="rp-tag">{{ $news->created_at?->format('M d, Y') }}</span></div></div>
                @empty
                    <div class="rp-empty"><div class="rp-empty-icon">📰</div><strong>No news</strong><p>Department news will appear here.</p></div>
                @endforelse
            </div>
        </div>
    </section>
</div>