<section class="rp-hero">
    <div class="rp-hero-content">
        <div class="rp-user">
            <img class="rp-avatar" src="{{ $avatarUrl }}" alt="Profile image">
            <div>
                <div class="rp-badges">
                    <span class="rp-badge-light">{{ $roleLabel }}</span>
                    <span class="rp-badge-light">Profile {{ $profileCompletion }}% Complete</span>
                </div>
                <h1 class="rp-name">{{ $user?->name }}</h1>
                <p class="rp-email">{{ $user?->email }}</p>
                <div class="rp-meta">
                    <span>{{ $department }}</span>
                    <span>{{ $faculty }}</span>
                </div>
            </div>
        </div>

        <div class="rp-progress">
            <div class="rp-progress-head">
                <span>Profile Completion</span>
                <span>{{ $profileCompletion }}%</span>
            </div>
            <div class="rp-progress-track">
                <div class="rp-progress-fill" style="width: {{ $profileCompletion }}%"></div>
            </div>
            <p class="rp-progress-note">Complete the contact and academic information to make this profile more reliable.</p>
        </div>
    </div>
</section>