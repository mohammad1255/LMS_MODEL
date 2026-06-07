<style>
    .ssp-wrap {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .ssp-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 28px;
        padding: 24px;
        box-shadow: 0 12px 35px rgba(15, 23, 42, .06);
    }

    .dark .ssp-card {
        background: #111827;
        border-color: rgba(255,255,255,.08);
    }

    .ssp-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 18px;
        margin-bottom: 22px;
    }

    .ssp-title {
        margin: 0;
        color: #111827;
        font-size: 21px;
        font-weight: 950;
    }

    .dark .ssp-title,
    .dark .ssp-course-title {
        color: white;
    }

    .ssp-subtitle {
        margin: 7px 0 0;
        color: #6b7280;
        font-size: 13px;
        line-height: 1.6;
    }

    .ssp-pill {
        display: inline-flex;
        align-items: center;
        border-radius: 999px;
        padding: 7px 12px;
        background: #fff7ed;
        border: 1px solid #fed7aa;
        color: #c2410c;
        font-size: 12px;
        font-weight: 850;
        white-space: nowrap;
    }

    .ssp-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .ssp-course {
        border-radius: 26px;
        padding: 20px;
        border: 1px solid #e5e7eb;
        background:
            radial-gradient(circle at top right, rgba(245, 158, 11, .12), transparent 35%),
            #ffffff;
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .ssp-course:hover {
        transform: translateY(-3px);
        box-shadow: 0 18px 35px rgba(15, 23, 42, .08);
    }

    .dark .ssp-course {
        background:
            radial-gradient(circle at top right, rgba(245, 158, 11, .18), transparent 35%),
            rgba(255,255,255,.03);
        border-color: rgba(255,255,255,.08);
    }

    .ssp-course-top {
        display: flex;
        gap: 18px;
        align-items: center;
    }

    .ssp-circle {
        --value: 0;
        width: 106px;
        height: 106px;
        flex: 0 0 106px;
        border-radius: 999px;
        display: grid;
        place-items: center;
        position: relative;
        background:
            conic-gradient(#f59e0b calc(var(--value) * 1%), #e5e7eb 0);
    }

    .ssp-circle::before {
        content: "";
        position: absolute;
        width: 78px;
        height: 78px;
        border-radius: 999px;
        background: #fff;
    }

    .dark .ssp-circle::before {
        background: #111827;
    }

    .ssp-circle span {
        position: relative;
        z-index: 2;
        color: #111827;
        font-size: 23px;
        font-weight: 950;
    }

    .dark .ssp-circle span {
        color: white;
    }

    .ssp-course-title {
        margin: 0;
        color: #111827;
        font-size: 15px;
        font-weight: 900;
        line-height: 1.35;
    }

    .ssp-course-meta {
        margin: 7px 0 0;
        color: #6b7280;
        font-size: 12px;
        line-height: 1.5;
    }

    .ssp-bars {
        margin-top: 18px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .ssp-bar-head {
        display: flex;
        justify-content: space-between;
        color: #374151;
        font-size: 12px;
        font-weight: 850;
        margin-bottom: 6px;
    }

    .dark .ssp-bar-head {
        color: #d1d5db;
    }

    .ssp-track {
        height: 8px;
        border-radius: 999px;
        background: #f1f5f9;
        overflow: hidden;
    }

    .dark .ssp-track {
        background: rgba(255,255,255,.08);
    }

    .ssp-fill-study {
        height: 100%;
        border-radius: 999px;
        background: #f59e0b;
    }

    .ssp-fill-exam {
        height: 100%;
        border-radius: 999px;
        background: #10b981;
    }

    .ssp-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 16px;
    }

    .ssp-tag {
        display: inline-flex;
        align-items: center;
        border-radius: 999px;
        padding: 6px 10px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        color: #334155;
        font-size: 12px;
        font-weight: 800;
    }

    .ssp-tag-study {
        background: #fff7ed;
        border-color: #fed7aa;
        color: #c2410c;
    }

    .ssp-tag-exam {
        background: #ecfdf5;
        border-color: #a7f3d0;
        color: #047857;
    }

    .ssp-focus {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 18px;
        align-items: center;
        padding: 18px;
        border-radius: 24px;
        background: #fffbeb;
        border: 1px solid #fde68a;
        margin-bottom: 20px;
    }

    .ssp-focus-title {
        margin: 0;
        color: #92400e;
        font-size: 15px;
        font-weight: 900;
    }

    .ssp-focus-text {
        margin: 5px 0 0;
        color: #b45309;
        font-size: 13px;
        line-height: 1.5;
    }

    .ssp-empty {
        text-align: center;
        padding: 38px 18px;
        border-radius: 24px;
        border: 1px dashed #cbd5e1;
        color: #64748b;
    }

    @media (max-width: 1200px) {
        .ssp-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 760px) {
        .ssp-grid {
            grid-template-columns: 1fr;
        }

        .ssp-header,
        .ssp-focus {
            grid-template-columns: 1fr;
            flex-direction: column;
        }

        .ssp-course-top {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="ssp-wrap">
    <div class="ssp-card">
        <div class="ssp-header">
            <div>
                <h2 class="ssp-title">My Study & Questions Progress</h2>
                <p class="ssp-subtitle">
                    Each circle shows the total progress for a course based on studied materials and completed exams.
                </p>
            </div>

            <span class="ssp-pill">{{ $courses->count() }} Courses</span>
        </div>

        @if($focusCourse)
            <div class="ssp-focus">
                <div>
                    <h3 class="ssp-focus-title">Suggested Focus</h3>
                    <p class="ssp-focus-text">
                        You may focus next on
                        <strong>{{ $focusCourse->name }}</strong>
                        because its current progress is
                        <strong>{{ $focusCourse->progress['overall_progress'] }}%</strong>.
                    </p>
                </div>

                <span class="ssp-pill">
                    Needs Attention
                </span>
            </div>
        @endif

        @if($courses->isNotEmpty())
            <div class="ssp-grid">
                @foreach($courses as $course)
                    @php
                        $progress = $course->progress;
                        $yearLabel = $course->academicYear?->label
                            ?? ($course->academicYear?->year_number ? 'Year ' . $course->academicYear->year_number : null);
                    @endphp

                    <div class="ssp-course">
                        <div class="ssp-course-top">
                            <div class="ssp-circle" style="--value: {{ $progress['overall_progress'] }}">
                                <span>{{ $progress['overall_progress'] }}%</span>
                            </div>

                            <div>
                                <h3 class="ssp-course-title">{{ $course->name }}</h3>

                                <p class="ssp-course-meta">
                                    {{ $course->code ?? 'No code' }}

                                    @if($yearLabel)
                                        · {{ $yearLabel }}
                                    @endif

                                    @if($course->owner)
                                        · {{ $course->owner->name }}
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="ssp-bars">
                            <div>
                                <div class="ssp-bar-head">
                                    <span>Study Materials</span>
                                    <span>
                                        {{ $progress['studied_materials'] }}/{{ $progress['total_materials'] }}
                                        · {{ $progress['study_progress'] }}%
                                    </span>
                                </div>

                                <div class="ssp-track">
                                    <div class="ssp-fill-study" style="width: {{ $progress['study_progress'] }}%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="ssp-bar-head">
                                    <span>Questions / Exams</span>
                                    <span>
                                        {{ $progress['completed_exams'] }}/{{ $progress['total_exams'] }}
                                        · {{ $progress['exam_progress'] }}%
                                    </span>
                                </div>

                                <div class="ssp-track">
                                    <div class="ssp-fill-exam" style="width: {{ $progress['exam_progress'] }}%"></div>
                                </div>
                            </div>
                        </div>

                        <div class="ssp-tags">
                            <span class="ssp-tag ssp-tag-study">
                                {{ $progress['studied_materials'] }} Studied
                            </span>

                            <span class="ssp-tag ssp-tag-exam">
                                {{ $progress['completed_exams'] }} Exams Done
                            </span>

                            <span class="ssp-tag">
                                {{ $progress['total_materials'] + $progress['total_exams'] }} Total Items
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="ssp-empty">
                <strong>No courses found</strong>
                <p>Assign a department to the student profile to display learning progress.</p>
            </div>
        @endif
    </div>
</div>