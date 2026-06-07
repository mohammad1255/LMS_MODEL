@php
    $avatarUrl = $profile?->image_path
        ? asset('storage/' . $profile->image_path)
        : 'https://ui-avatars.com/api/?name=' . urlencode($user?->name ?? 'Student') . '&background=F59E0B&color=ffffff&size=256';
@endphp

<style>
    .sd-hero {
        border-radius: 30px;
        padding: 30px;
        color: white;
        background:
            radial-gradient(circle at top right, rgba(255,255,255,.34), transparent 32%),
            linear-gradient(135deg, #f59e0b 0%, #f97316 48%, #c2410c 100%);
        box-shadow: 0 20px 50px rgba(217, 119, 6, .24);
        overflow: hidden;
        position: relative;
    }

    .sd-hero::after {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        right: -90px;
        bottom: -135px;
        border-radius: 999px;
        background: rgba(255,255,255,.14);
    }

    .sd-hero-inner {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: 1.2fr .8fr;
        gap: 26px;
        align-items: center;
    }

    .sd-user {
        display: flex;
        gap: 22px;
        align-items: center;
    }

    .sd-avatar {
        width: 112px;
        height: 112px;
        border-radius: 28px;
        object-fit: cover;
        border: 5px solid rgba(255,255,255,.48);
        box-shadow: 0 18px 34px rgba(0,0,0,.18);
        background: rgba(255,255,255,.18);
    }

    .sd-kicker {
        display: inline-flex;
        padding: 7px 13px;
        border-radius: 999px;
        background: rgba(255,255,255,.18);
        border: 1px solid rgba(255,255,255,.28);
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .sd-title {
        margin: 0;
        font-size: 32px;
        line-height: 1.15;
        font-weight: 900;
    }

    .sd-subtitle {
        margin: 9px 0 0;
        opacity: .92;
        font-size: 14px;
        line-height: 1.6;
    }

    .sd-stat-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .sd-stat {
        border-radius: 20px;
        padding: 16px;
        background: rgba(255,255,255,.16);
        border: 1px solid rgba(255,255,255,.25);
        backdrop-filter: blur(8px);
    }

    .sd-stat-label {
        font-size: 12px;
        font-weight: 700;
        opacity: .86;
    }

    .sd-stat-value {
        margin-top: 7px;
        font-size: 28px;
        line-height: 1;
        font-weight: 950;
    }

    .sd-progress {
        margin-top: 16px;
        border-radius: 18px;
        padding: 14px 16px;
        background: rgba(255,255,255,.14);
        border: 1px solid rgba(255,255,255,.24);
    }

    .sd-progress-head {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 9px;
    }

    .sd-progress-track {
        height: 9px;
        border-radius: 999px;
        overflow: hidden;
        background: rgba(255,255,255,.25);
    }

    .sd-progress-fill {
        height: 100%;
        border-radius: 999px;
        background: white;
    }

    @media (max-width: 1000px) {
        .sd-hero-inner {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 650px) {
        .sd-user {
            flex-direction: column;
            align-items: flex-start;
        }

        .sd-stat-grid {
            grid-template-columns: 1fr;
        }

        .sd-title {
            font-size: 26px;
        }
    }
</style>

<div class="sd-hero">
    <div class="sd-hero-inner">
        <div class="sd-user">
            <img class="sd-avatar" src="{{ $avatarUrl }}" alt="Student Avatar">

            <div>
                <span class="sd-kicker">Student Learning Dashboard</span>

                <h2 class="sd-title">
                    Welcome back, {{ $user?->name }}
                </h2>

                <p class="sd-subtitle">
                    {{ $department }} · {{ $faculty }}
                </p>

                <div class="sd-progress">
                    <div class="sd-progress-head">
                        <span>Overall Learning Progress</span>
                        <span>{{ $stats['overall_progress'] }}%</span>
                    </div>

                    <div class="sd-progress-track">
                        <div class="sd-progress-fill" style="width: {{ $stats['overall_progress'] }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="sd-stat-grid">
            <div class="sd-stat">
                <div class="sd-stat-label">My Courses</div>
                <div class="sd-stat-value">{{ $stats['courses'] }}</div>
            </div>

            <div class="sd-stat">
                <div class="sd-stat-label">Studied Materials</div>
                <div class="sd-stat-value">{{ $stats['studied_materials'] }}/{{ $stats['total_materials'] }}</div>
            </div>

            <div class="sd-stat">
                <div class="sd-stat-label">Completed Exams</div>
                <div class="sd-stat-value">{{ $stats['completed_exams'] }}/{{ $stats['total_exams'] }}</div>
            </div>

            <div class="sd-stat">
                <div class="sd-stat-label">Overall Progress</div>
                <div class="sd-stat-value">{{ $stats['overall_progress'] }}%</div>
            </div>
        </div>
    </div>
</div>