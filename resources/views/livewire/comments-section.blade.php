@php
    $avatar = function ($u) {
        $path = $u?->profile?->image_path ?? null;

        return $path
            ? asset('storage/' . $path)
            : 'https://ui-avatars.com/api/?background=F59E0B&color=fff&name=' . urlencode($u?->name ?? 'User');
    };
@endphp

<div class="uc-wrap">
    @once
        <style>
            .uc-wrap {
                padding: 22px;
            }

            .uc-head {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                padding-bottom: 16px;
                border-bottom: 1px solid #f1f5f9;
            }

            .dark .uc-head {
                border-color: rgba(255,255,255,.08);
            }

            .uc-title {
                margin: 0;
                color: #111827;
                font-size: 18px;
                font-weight: 950;
            }

            .dark .uc-title,
            .dark .uc-name {
                color: #fff;
            }

            .uc-count {
                padding: 6px 10px;
                border-radius: 999px;
                background: #fff7ed;
                border: 1px solid #fed7aa;
                color: #c2410c;
                font-size: 12px;
                font-weight: 850;
            }

            .uc-form {
                display: flex;
                gap: 12px;
                padding: 18px 0;
                border-bottom: 1px solid #f1f5f9;
            }

            .dark .uc-form {
                border-color: rgba(255,255,255,.08);
            }

            .uc-avatar {
                width: 40px;
                height: 40px;
                border-radius: 14px;
                object-fit: cover;
                flex: 0 0 40px;
                border: 2px solid #fff7ed;
            }

            .uc-input-wrap {
                flex: 1;
            }

            .uc-textarea {
                width: 100%;
                min-height: 52px;
                resize: vertical;
                border: 1px solid #e5e7eb;
                border-radius: 18px;
                padding: 12px 14px;
                font-size: 14px;
                color: #111827;
                background: #ffffff;
                outline: none;
                transition: .18s ease;
            }

            .uc-textarea:focus {
                border-color: #f59e0b;
                box-shadow: 0 0 0 4px rgba(245, 158, 11, .14);
            }

            .uc-form-footer {
                margin-top: 10px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
            }

            .uc-error {
                color: #dc2626;
                font-size: 12px;
                font-weight: 750;
            }

            .uc-send {
                border: none;
                border-radius: 999px;
                padding: 9px 15px;
                background: #f59e0b;
                color: white;
                font-size: 13px;
                font-weight: 900;
                cursor: pointer;
                transition: .18s ease;
            }

            .uc-send:hover {
                background: #d97706;
                transform: translateY(-1px);
            }

            .uc-list {
                display: flex;
                flex-direction: column;
                gap: 16px;
                padding-top: 18px;
            }

            .uc-comment {
                display: flex;
                gap: 12px;
            }

            .uc-bubble {
                flex: 1;
                border-radius: 20px;
                background: #f8fafc;
                border: 1px solid #e5e7eb;
                padding: 13px 15px;
            }

            .dark .uc-bubble {
                background: rgba(255,255,255,.04);
                border-color: rgba(255,255,255,.08);
            }

            .uc-row {
                display: flex;
                justify-content: space-between;
                gap: 12px;
                align-items: flex-start;
            }

            .uc-name {
                color: #111827;
                font-size: 13px;
                font-weight: 900;
            }

            .uc-time {
                color: #94a3b8;
                font-size: 12px;
                white-space: nowrap;
            }

            .uc-body {
                margin: 7px 0 0;
                color: #475569;
                font-size: 14px;
                line-height: 1.65;
            }

            .dark .uc-body {
                color: #cbd5e1;
            }

            .uc-actions {
                margin-top: 8px;
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .uc-delete {
                border: none;
                background: transparent;
                color: #ef4444;
                cursor: pointer;
                font-size: 12px;
                font-weight: 800;
            }

            .uc-empty {
                text-align: center;
                padding: 34px 18px;
                color: #64748b;
            }
        </style>
    @endonce

    <div class="uc-head">
        <h2 class="uc-title">Discussion</h2>
        <span class="uc-count">{{ $comments->count() }} comments</span>
    </div>

    @auth
        @php $me = auth()->user(); @endphp

        <form wire:submit.prevent="addComment" class="uc-form">
            <img class="uc-avatar" src="{{ $avatar($me) }}" alt="{{ $me?->name }}">

            <div class="uc-input-wrap">
                <textarea
                    wire:model.defer="body"
                    class="uc-textarea"
                    placeholder="Write a thoughtful comment..."
                ></textarea>

                <div class="uc-form-footer">
                    <div>
                        @error('body')
                            <span class="uc-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="uc-send">
                        Send Comment
                    </button>
                </div>
            </div>
        </form>
    @endauth

    <div class="uc-list">
        @forelse($comments as $comment)
            <div class="uc-comment" wire:key="comment-{{ $comment->id }}">
                <img
                    class="uc-avatar"
                    src="{{ $avatar($comment->user) }}"
                    alt="{{ $comment->user?->name }}"
                >

                <div class="uc-bubble">
                    <div class="uc-row">
                        <div>
                            <div class="uc-name">{{ $comment->user?->name ?? 'Unknown User' }}</div>
                            <div class="uc-time">{{ $comment->created_at?->diffForHumans() }}</div>
                        </div>
                    </div>

                    <p class="uc-body">{{ $comment->body }}</p>

                    <div class="uc-actions">
                        <livewire:comment-like-button
                            :comment="$comment"
                            :wire:key="'comment-like-'.$comment->id"
                        />

                        @if($comment->user_id === auth()->id() || auth()->user()?->hasRole('super_admin'))
                            <button
                                type="button"
                                class="uc-delete"
                                wire:click="deleteComment({{ $comment->id }})"
                                wire:confirm="Delete this comment?"
                            >
                                Delete
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="uc-empty">
                <strong>No comments yet</strong>
                <p>Start the discussion with the first comment.</p>
            </div>
        @endforelse
    </div>
</div>