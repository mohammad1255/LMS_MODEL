@php
    $user = $record->user;
    $profile = $user?->profile;

    $images = is_array($record->images) ? $record->images : [];

    $makeImageUrl = function ($img) {
        if (! $img) {
            return null;
        }

        if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) {
            return $img;
        }

        $path = ltrim($img, '/');

        if (str_starts_with($path, 'storage/')) {
            $path = str_replace('storage/', '', $path);
        }

        if (str_starts_with($path, 'public/')) {
            $path = str_replace('public/', '', $path);
        }

        return route('news.images.show', ['path' => $path]);
    };

    $imageUrls = collect($images)
        ->filter()
        ->map(fn ($img) => $makeImageUrl($img))
        ->filter()
        ->values()
        ->all();

    $isOwner = auth()->id() === $user?->id;
    $canEdit = $isOwner || auth()->user()?->hasRole('super_admin');

    $isDepartmentOnly = $record->audience_type === 'department_only';

    $departmentName = $record->department?->name
        ?? $record->user?->profile?->department?->name
        ?? 'Department';

    $avatarUrl = $profile?->image_path
        ? route('news.images.show', ['path' => ltrim($profile->image_path, '/')])
        : 'https://ui-avatars.com/api/?background=F59E0B&color=fff&name=' . urlencode($user?->name ?? 'User');

    $newsUrl = Route::has('filament.adminPanel.resources.news.view')
        ? route('filament.adminPanel.resources.news.view', ['record' => $record])
        : url('/adminPanel/news/' . $record->id);
@endphp

@once
    <style>
        .un-card {
            width: 100%;
            max-width: 900px;
            margin: 24px auto;
            overflow: hidden;
            border-radius: 28px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            box-shadow: 0 14px 40px rgba(15, 23, 42, .07);
        }

        .dark .un-card {
            background: #111827;
            border-color: rgba(255,255,255,.08);
        }

        .un-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            padding: 20px 22px;
            border-bottom: 1px solid #f1f5f9;
        }

        .dark .un-head {
            border-color: rgba(255,255,255,.08);
        }

        .un-author {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .un-avatar {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            object-fit: cover;
            border: 2px solid #fff7ed;
            box-shadow: 0 8px 18px rgba(15, 23, 42, .08);
            background: #f59e0b;
        }

        .un-author-name {
            margin: 0;
            color: #111827;
            font-size: 15px;
            font-weight: 900;
        }

        .dark .un-author-name,
        .dark .un-title {
            color: #fff;
        }

        .un-meta {
            margin-top: 4px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
        }

        .un-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 850;
            white-space: nowrap;
        }

        .un-badge-public {
            color: #047857;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
        }

        .un-badge-dept {
            color: #b45309;
            background: #fffbeb;
            border: 1px solid #fde68a;
        }

        .un-actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .un-icon-btn {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 999px;
            border: 1px solid #e5e7eb;
            background: #ffffff;
            color: #475569;
            cursor: pointer;
            text-decoration: none;
            transition: .18s ease;
        }

        .un-icon-btn:hover {
            transform: translateY(-1px);
            background: #fff7ed;
            border-color: #fed7aa;
            color: #c2410c;
        }

        .un-body {
            padding: 22px;
        }

        .un-title {
            margin: 0 0 12px;
            color: #111827;
            font-size: 23px;
            line-height: 1.35;
            font-weight: 950;
        }

        .un-content {
            color: #475569;
            font-size: 14px;
            line-height: 1.8;
        }

        .dark .un-content {
            color: #cbd5e1;
        }

        .un-content p {
            margin: 0 0 10px;
        }

        .un-gallery-grid {
            margin-top: 18px;
            display: grid;
            gap: 8px;
            border-radius: 24px;
            overflow: hidden;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
        }

        .dark .un-gallery-grid {
            background: rgba(255,255,255,.03);
            border-color: rgba(255,255,255,.08);
        }

        .un-gallery-grid.images-1 {
            grid-template-columns: 1fr;
        }

        .un-gallery-grid.images-2 {
            grid-template-columns: repeat(2, 1fr);
        }

        .un-gallery-grid.images-3,
        .un-gallery-grid.images-4 {
            grid-template-columns: repeat(2, 1fr);
        }

        .un-gallery-item {
            position: relative;
            display: block;
            min-height: 210px;
            overflow: hidden;
            background: #f1f5f9;
            text-decoration: none;
        }

        .un-gallery-grid.images-1 .un-gallery-item {
            min-height: 390px;
        }

        .un-gallery-item img {
            width: 100%;
            height: 100%;
            min-height: inherit;
            display: block;
            object-fit: cover;
            transition: transform .22s ease;
        }

        .un-gallery-item:hover img {
            transform: scale(1.035);
        }

        .un-more-images {
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
            background: rgba(15, 23, 42, .62);
            color: #fff;
            font-size: 34px;
            font-weight: 950;
        }

        .un-footer {
            padding: 16px 22px 20px;
            border-top: 1px solid #f1f5f9;
        }

        .dark .un-footer {
            border-color: rgba(255,255,255,.08);
        }

        .un-footer-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 4px;
        }

        .un-comments-link {
            color: #64748b;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
            white-space: nowrap;
        }

        .un-comments-link:hover {
            color: #c2410c;
        }

        .un-no-images {
            margin-top: 16px;
            padding: 22px;
            text-align: center;
            border-radius: 20px;
            border: 1px dashed #cbd5e1;
            color: #64748b;
            font-size: 13px;
            font-weight: 700;
        }

        @media (max-width: 720px) {
            .un-card {
                margin: 16px auto;
                border-radius: 22px;
            }

            .un-head,
            .un-body,
            .un-footer {
                padding-left: 16px;
                padding-right: 16px;
            }

            .un-title {
                font-size: 20px;
            }

            .un-footer-top {
                align-items: flex-start;
                flex-direction: column;
            }

            .un-gallery-grid.images-2,
            .un-gallery-grid.images-3,
            .un-gallery-grid.images-4 {
                grid-template-columns: 1fr;
            }

            .un-gallery-item,
            .un-gallery-grid.images-1 .un-gallery-item {
                min-height: 240px;
            }
        }
    </style>
@endonce

<div
    class="un-card"
    x-data="{
        copied: false,
        copyLink() {
            navigator.clipboard.writeText('{{ $newsUrl }}');
            this.copied = true;
            setTimeout(() => this.copied = false, 1600);
        }
    }"
>
    <div class="un-head">
        <div class="un-author">
            <img class="un-avatar" src="{{ $avatarUrl }}" alt="{{ $user?->name }}">

            <div>
                <h3 class="un-author-name">{{ $user?->name ?? 'Unknown User' }}</h3>

                <div class="un-meta">
                    <span>{{ $record->created_at?->diffForHumans() }}</span>

                    @if($isDepartmentOnly)
                        <span class="un-badge un-badge-dept">🏫 {{ $departmentName }}</span>
                    @else
                        <span class="un-badge un-badge-public">🌐 All University</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="un-actions">
            <button type="button" class="un-icon-btn" x-on:click="copyLink()" title="Copy link">
                <span x-show="!copied">🔗</span>
                <span x-show="copied" x-cloak>✓</span>
            </button>

            @if($canEdit)
                <a
                    class="un-icon-btn"
                    href="{{ route('filament.adminPanel.resources.news.edit', ['record' => $record]) }}"
                    title="Edit post"
                >
                    ✎
                </a>
            @endif
        </div>
    </div>

    <div class="un-body">
        <h2 class="un-title">{{ $record->title }}</h2>

        <div class="un-content">
            {!! $record->body !!}
        </div>

        @if(count($imageUrls) > 0)
            <div class="un-gallery-grid images-{{ min(count($imageUrls), 4) }}">
                @foreach($imageUrls as $index => $imageUrl)
                    @if($index < 4)
                        <a href="{{ $imageUrl }}" target="_blank" class="un-gallery-item">
                            <img
                                src="{{ $imageUrl }}"
                                alt="News image"
                                loading="lazy"
                            >

                            @if($index === 3 && count($imageUrls) > 4)
                                <span class="un-more-images">
                                    +{{ count($imageUrls) - 4 }}
                                </span>
                            @endif
                        </a>
                    @endif
                @endforeach
            </div>
        @else
            <div class="un-no-images">
                No images attached to this post.
            </div>
        @endif
    </div>

    <div class="un-footer">
        <div class="un-footer-top">
            <livewire:news-reactions-bar :news="$record" :wire:key="'news-reactions-'.$record->id" />

            <a class="un-comments-link" href="{{ $newsUrl }}">
                {{ $record->comments_count ?? $record->comments()->count() }}
                comment{{ (($record->comments_count ?? $record->comments()->count()) == 1) ? '' : 's' }}
            </a>
        </div>
    </div>
</div>