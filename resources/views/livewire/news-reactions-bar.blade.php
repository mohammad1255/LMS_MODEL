<div class="nr-wrap">
    @once
        <style>
            .nr-wrap {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            .nr-summary {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                color: #64748b;
                font-size: 13px;
            }

            .nr-emojis {
                display: flex;
                align-items: center;
            }

            .nr-emoji-small {
                width: 26px;
                height: 26px;
                display: grid;
                place-items: center;
                margin-left: -6px;
                border-radius: 999px;
                background: white;
                border: 1px solid #e5e7eb;
                font-size: 14px;
                box-shadow: 0 4px 10px rgba(15, 23, 42, .08);
            }

            .nr-emoji-small:first-child {
                margin-left: 0;
            }

            .nr-actions {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
            }

            .nr-btn {
                display: inline-flex;
                align-items: center;
                gap: 7px;
                padding: 8px 12px;
                border-radius: 999px;
                border: 1px solid #e5e7eb;
                background: #ffffff;
                color: #334155;
                font-size: 13px;
                font-weight: 800;
                cursor: pointer;
                transition: .18s ease;
            }

            .nr-btn:hover {
                transform: translateY(-1px);
                border-color: #f59e0b;
                background: #fff7ed;
                color: #c2410c;
            }

            .nr-btn.active {
                background: #fff7ed;
                border-color: #f59e0b;
                color: #c2410c;
                box-shadow: 0 8px 18px rgba(245, 158, 11, .16);
            }

            .nr-count {
                min-width: 20px;
                height: 20px;
                padding: 0 6px;
                border-radius: 999px;
                display: inline-grid;
                place-items: center;
                background: #f1f5f9;
                color: #475569;
                font-size: 11px;
                font-weight: 900;
            }

            .nr-btn.active .nr-count {
                background: #fed7aa;
                color: #9a3412;
            }
        </style>
    @endonce

    <div class="nr-summary">
        <div class="nr-emojis">
            @foreach($reactionTypes as $type => $reaction)
                @if(($counts[$type] ?? 0) > 0)
                    <span class="nr-emoji-small" title="{{ $reaction['label'] }}">
                        {{ $reaction['emoji'] }}
                    </span>
                @endif
            @endforeach

            @if($total > 0)
                <span style="margin-left: 8px;">
                    {{ $total }} reaction{{ $total > 1 ? 's' : '' }}
                </span>
            @else
                <span>Be the first to react</span>
            @endif
        </div>
    </div>

    <div class="nr-actions">
        @foreach($reactionTypes as $type => $reaction)
            <button
                type="button"
                wire:click="react('{{ $type }}')"
                class="nr-btn {{ $selectedReaction === $type ? 'active' : '' }}"
            >
                <span>{{ $reaction['emoji'] }}</span>
                <span>{{ $reaction['label'] }}</span>

                @if(($counts[$type] ?? 0) > 0)
                    <span class="nr-count">{{ $counts[$type] }}</span>
                @endif
            </button>
        @endforeach
    </div>
</div>