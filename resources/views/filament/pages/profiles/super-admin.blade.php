<div class="rp-page">
    @include('filament.pages.profiles.partials.hero')

    <section class="rp-stats">
        <div class="rp-stat"><div class="rp-stat-top"><span>Total Users</span><span class="rp-icon">👥</span></div><div class="rp-stat-value">{{ $stats['users'] }}</div><div class="rp-stat-note">All registered users.</div></div>
        <div class="rp-stat"><div class="rp-stat-top"><span>Admin Accounts</span><span class="rp-icon">🛡️</span></div><div class="rp-stat-value">{{ $stats['admins'] }}</div><div class="rp-stat-note">Super admins, deans, and professors.</div></div>
        <div class="rp-stat"><div class="rp-stat-top"><span>Students</span><span class="rp-icon">🎓</span></div><div class="rp-stat-value">{{ $stats['students'] }}</div><div class="rp-stat-note">Students and representatives.</div></div>
        <div class="rp-stat"><div class="rp-stat-top"><span>Courses</span><span class="rp-icon">📚</span></div><div class="rp-stat-value">{{ $stats['courses'] }}</div><div class="rp-stat-note">All system courses.</div></div>
    </section>

    <section class="rp-grid">
        <div class="rp-col">
            <div class="rp-card">
                <div class="rp-card-header"><div><h2 class="rp-card-title">System Role Distribution</h2><p class="rp-card-subtitle">Users grouped by application role.</p></div><span class="rp-pill">{{ $stats['faculties'] }} Faculties · {{ $stats['departments'] }} Departments</span></div>
                <div class="rp-list">
                    @foreach($roleStats as $label => $count)
                        <div class="rp-item"><div><h3 class="rp-item-title">{{ $label }}</h3><p class="rp-item-subtitle">Registered accounts with this role.</p></div><div class="rp-tags"><span class="rp-tag">{{ $count }} Users</span></div></div>
                    @endforeach
                </div>
            </div>

            <div class="rp-card">
                <div class="rp-card-header"><div><h2 class="rp-card-title">Recent Users</h2><p class="rp-card-subtitle">Latest user accounts created in the system.</p></div></div>
                <div class="rp-list">
                    @forelse($recentUsers as $recentUser)
                        <div class="rp-item"><div><h3 class="rp-item-title">{{ $recentUser->name }}</h3><p class="rp-item-subtitle">{{ $recentUser->email }}</p></div><div class="rp-tags"><span class="rp-tag">{{ str($recentUser->getRoleNames()->first() ?? 'user')->replace('_',' ')->title() }}</span><span class="rp-tag">{{ $recentUser->profile?->department?->name ?? 'No department' }}</span></div></div>
                    @empty
                        <div class="rp-empty"><div class="rp-empty-icon">👥</div><strong>No users</strong><p>Recent users will appear here.</p></div>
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
            <div class="rp-card-header"><div><h2 class="rp-card-title">Recent News</h2><p class="rp-card-subtitle">Latest news posts in the system.</p></div><span class="rp-pill">{{ $stats['news'] }} News</span></div>
            <div class="rp-list">
                @forelse($recentNews as $news)
                    <div class="rp-item"><div><h3 class="rp-item-title">{{ $news->title }}</h3><p class="rp-item-subtitle">{{ $news->department?->name ?? 'General' }} · {{ $news->user?->name ?? 'System' }}</p></div><div class="rp-tags"><span class="rp-tag">{{ $news->created_at?->format('M d, Y') }}</span></div></div>
                @empty
                    <div class="rp-empty"><div class="rp-empty-icon">📰</div><strong>No news</strong><p>News will appear here.</p></div>
                @endforelse
            </div>
        </div>

        <div class="rp-card">
            <div class="rp-card-header"><div><h2 class="rp-card-title">Recent Tasks</h2><p class="rp-card-subtitle">Latest tasks created or updated in the system.</p></div><span class="rp-pill">{{ $stats['tasks'] }} Tasks</span></div>
            <div class="rp-list">
                @forelse($recentTasks as $task)
                    <div class="rp-item"><div><h3 class="rp-item-title">{{ $task->title }}</h3><p class="rp-item-subtitle">Assigned to {{ $task->assignedTo?->name ?? 'Unknown' }} · Created by {{ $task->createdBy?->name ?? 'System' }}</p></div><div class="rp-tags"><span class="rp-tag rp-status-{{ $task->status ?? 'pending' }}">{{ $statusLabels[$task->status] ?? str($task->status)->replace('_',' ')->title() }}</span></div></div>
                @empty
                    <div class="rp-empty"><div class="rp-empty-icon">📌</div><strong>No tasks</strong><p>Recent tasks will appear here.</p></div>
                @endforelse
            </div>
        </div>
    </section>
</div>