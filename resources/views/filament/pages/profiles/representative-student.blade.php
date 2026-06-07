@include('filament.pages.profiles.student')

<div class="rp-page" style="margin-top:22px;">
    <section class="rp-stats">
        <div class="rp-stat"><div class="rp-stat-top"><span>Department Students</span><span class="rp-icon">👥</span></div><div class="rp-stat-value">{{ $representativeStats['department_students'] }}</div><div class="rp-stat-note">Students in the representative's department.</div></div>
        <div class="rp-stat"><div class="rp-stat-top"><span>Department News</span><span class="rp-icon">📰</span></div><div class="rp-stat-value">{{ $representativeStats['department_news'] }}</div><div class="rp-stat-note">News related to the department.</div></div>
        <div class="rp-stat"><div class="rp-stat-top"><span>Department Tasks</span><span class="rp-icon">📌</span></div><div class="rp-stat-value">{{ $representativeStats['department_tasks'] }}</div><div class="rp-stat-note">Tasks linked to the department.</div></div>
        <div class="rp-stat"><div class="rp-stat-top"><span>Representative Role</span><span class="rp-icon">⭐</span></div><div class="rp-stat-value">ON</div><div class="rp-stat-note">This user has representative-student access.</div></div>
    </section>

    <section class="rp-card">
        <div class="rp-card-header"><div><h2 class="rp-card-title">Department News Follow-up</h2><p class="rp-card-subtitle">Latest news visible in the representative's department.</p></div></div>
        <div class="rp-list">
            @forelse($departmentNews as $news)
                <div class="rp-item"><div><h3 class="rp-item-title">{{ $news->title }}</h3><p class="rp-item-subtitle">{{ $news->department?->name ?? 'General' }} · Posted by {{ $news->user?->name ?? 'System' }}</p></div><div class="rp-tags"><span class="rp-tag">{{ $news->created_at?->format('M d, Y') }}</span></div></div>
            @empty
                <div class="rp-empty"><div class="rp-empty-icon">📰</div><strong>No department news</strong><p>Department news will appear here.</p></div>
            @endforelse
        </div>
    </section>
</div>