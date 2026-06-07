<div class="clb-wrap">
    @once
        <style>
            .clb-wrap {
                display: inline-flex;
                align-items: center;
                gap: 5px;
            }

            .clb-btn {
                border: none;
                background: transparent;
                color: #94a3b8;
                cursor: pointer;
                font-size: 12px;
                font-weight: 850;
                display: inline-flex;
                align-items: center;
                gap: 4px;
                padding: 0;
                transition: .18s ease;
            }

            .clb-btn:hover {
                color: #ef4444;
                transform: translateY(-1px);
            }

            .clb-btn.liked {
                color: #ef4444;
            }

            .clb-count {
                color: #64748b;
                font-size: 12px;
                font-weight: 800;
            }
        </style>
    @endonce

    <button
        type="button"
        wire:click="toggleLike"
        class="clb-btn {{ $liked ? 'liked' : '' }}"
    >
        <span>{{ $liked ? '❤️' : '♡' }}</span>
        <span>{{ $liked ? 'Liked' : 'Like' }}</span>
    </button>

    @if($likeCount > 0)
        <span class="clb-count">{{ $likeCount }}</span>
    @endif
</div>