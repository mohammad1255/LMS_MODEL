<x-filament::page>
    <style>
        .news-view-shell {
            max-width: 920px;
            margin: 0 auto;
        }

        .news-comments-card {
            margin: 22px auto 0;
            max-width: 880px;
            border-radius: 28px;
            background: white;
            border: 1px solid #e5e7eb;
            box-shadow: 0 14px 40px rgba(15, 23, 42, .06);
            overflow: hidden;
        }

        .dark .news-comments-card {
            background: #111827;
            border-color: rgba(255,255,255,.08);
        }
    </style>

    <div class="news-view-shell">
        @include('filament.resources.news-resource.card', ['record' => $news])

        <div class="news-comments-card">
            <livewire:comments-section :news="$news" />
        </div>
    </div>
</x-filament::page>