<div class="rp-card">
    <h2 class="rp-card-title">Contact Information</h2>
    <div class="rp-info-list">
        <div class="rp-info-row"><span class="rp-info-label">Email</span><span class="rp-info-value">{{ $user?->email }}</span></div>
        <div class="rp-info-row"><span class="rp-info-label">Phone</span><span class="rp-info-value">{{ $profile?->phone ?? 'Not set' }}</span></div>
        <div class="rp-info-row"><span class="rp-info-label">Address</span><span class="rp-info-value">{{ $profile?->address ?? 'Not set' }}</span></div>
        <div class="rp-info-row"><span class="rp-info-label">Department</span><span class="rp-info-value">{{ $department }}</span></div>
        <div class="rp-info-row"><span class="rp-info-label">Faculty</span><span class="rp-info-value">{{ $faculty }}</span></div>
    </div>
</div>

<div class="rp-card">
    <h2 class="rp-card-title">Profile Checklist</h2>
    <div class="rp-checklist">
        @foreach($completionFields as $label => $isCompleted)
            <div class="rp-check-row">
                <span class="rp-check-label">{{ $label }}</span>
                <span class="rp-tag {{ $isCompleted ? 'rp-done' : 'rp-missing' }}">{{ $isCompleted ? 'Done' : 'Missing' }}</span>
            </div>
        @endforeach
    </div>
</div>

<div class="rp-card">
    <h2 class="rp-card-title">About</h2>
    <p class="rp-item-subtitle" style="margin-top:14px;">{{ $profile?->bio ?: 'No biography has been added yet.' }}</p>
</div>